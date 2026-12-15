<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Sao lưu và phục hồi dữ liệu, theo mục 3.1.4 của đề cương. · [TV4]
 *
 * Bản sao lưu là file .sql gồm DROP TABLE, CREATE TABLE và một câu INSERT cho mỗi dòng dữ liệu, cùng dạng với
 * file database/bloomie.sql, nên Import được bằng phpMyAdmin, HeidiSQL hay lệnh mysql.
 * File nằm trong storage/app/private/backups: thư mục này không mở được từ trình duyệt và không đưa lên Git.
 * Chỉ quản trị viên vào được vì nhóm route /admin có middleware auth và admin.
 */
class BackupController extends Controller
{
    private const FOLDER = 'app/private/backups';

    public function index(): View
    {
        $backups = [];
        $folder = storage_path(self::FOLDER);

        if (is_dir($folder)) {
            // glob(): lấy mọi file .sql trong thư mục sao lưu
            foreach (glob($folder.'/*.sql') as $path) {
                $name = basename($path);

                // Chỉ liệt kê file có tên hợp lệ với route (chữ, số, dấu - và _) để các nút Tải về, Phục hồi, Xóa đều dùng được
                if (preg_match('/^[A-Za-z0-9_-]+\.sql$/', $name)) {
                    $backups[] = [
                        'name' => $name,
                        'size' => filesize($path),
                        'time' => filemtime($path),
                    ];
                }
            }
        }

        // Bản mới nhất lên đầu: so sánh thời điểm tạo file của 2 bản
        usort($backups, function ($first, $second) {
            return $second['time'] - $first['time'];
        });

        return view('admin.backups.index', ['backups' => $backups]);
    }

    public function store(): RedirectResponse
    {
        $fileName = $this->createBackup('bloomie');

        return back()->with('success', "Đã tạo bản sao lưu {$fileName}.");
    }

    /**
     * Tải một file .sql từ máy lên danh sách, VD file database/bloomie.sql hoặc bản đã tải về trước đó.
     * File chỉ được thêm vào danh sách; muốn nạp dữ liệu trong file phải bấm "Phục hồi" riêng.
     */
    public function upload(Request $request): RedirectResponse
    {
        $request->validate([
            'backup_file' => 'required|file|extensions:sql|max:20480',
        ], [
            'backup_file.required' => 'Bạn chọn file .sql cần tải lên nhé.',
            'backup_file.extensions' => 'Chỉ nhận file có đuôi .sql.',
            'backup_file.max' => 'File tối đa 20MB.',
        ]);

        // Đặt tên mới thay cho tên gốc: tên gốc có thể chứa khoảng trắng, chữ có dấu hay ký tự lạ
        $fileName = 'tai-len-'.date('Ymd-His').'.sql';
        $request->file('backup_file')->move(storage_path(self::FOLDER), $fileName);

        return back()->with('success', "Đã tải lên {$fileName}. Muốn nạp dữ liệu trong file thì bấm “Phục hồi” ở dòng của file đó.");
    }

    public function download(string $file): BinaryFileResponse
    {
        return response()->download($this->backupPath($file));
    }

    /**
     * Phục hồi: chạy lần lượt các câu lệnh SQL trong file, thay toàn bộ dữ liệu hiện tại bằng dữ liệu trong file.
     */
    public function restore(string $file): RedirectResponse
    {
        $path = $this->backupPath($file);

        // Không có CREATE TABLE thì không phải bản sao lưu CSDL: không chạy để tránh làm hỏng dữ liệu
        if (! str_contains(file_get_contents($path), 'CREATE TABLE')) {
            return back()->with('error', "File {$file} không phải bản sao lưu CSDL (không có lệnh CREATE TABLE) nên Bloomie không phục hồi.");
        }

        // Câu DROP TABLE, CREATE TABLE không hoàn tác được bằng transaction, nên sao lưu dữ liệu hiện tại trước:
        // phục hồi bị lỗi hoặc chọn nhầm file thì phục hồi lại bản này để quay về như cũ
        $safetyFile = $this->createBackup('truoc-phuc-hoi');

        $statement = '';
        $executed = 0;

        // Đọc từng dòng, gom lại thành câu lệnh; dòng kết thúc bằng dấu ; là hết một câu thì chạy câu đó.
        // Bọc trong try/finally để luôn bật lại FOREIGN_KEY_CHECKS = 1 dù có câu lệnh lỗi giữa chừng.
        try {
            foreach (file($path) as $line) {
                $trimmed = trim($line);

                // Bỏ dòng trống và dòng chú thích "--" nằm giữa các câu lệnh
                if ($statement === '' && ($trimmed === '' || str_starts_with($trimmed, '--'))) {
                    continue;
                }

                $statement .= $line;

                if (str_ends_with($trimmed, ';')) {
                    try {
                        DB::unprepared($statement);
                    } catch (Exception $e) {
                        return back()->with('error', 'Phục hồi dừng ở câu lệnh thứ '.($executed + 1).': '.Str::limit($e->getMessage(), 200)
                            .' Dữ liệu trước khi phục hồi đã được lưu ở file '.$safetyFile.'.');
                    }

                    $statement = '';
                    $executed++;
                }
            }
        } finally {
            DB::unprepared('SET FOREIGN_KEY_CHECKS = 1');
        }

        return back()->with('success', "Đã phục hồi dữ liệu từ {$file} ({$executed} câu lệnh). Dữ liệu cũ được lưu ở file {$safetyFile}.");
    }

    public function destroy(string $file): RedirectResponse
    {
        unlink($this->backupPath($file));

        return back()->with('success', "Đã xóa file {$file}.");
    }

    /**
     * Đường dẫn đầy đủ của một file sao lưu, file không có thì báo lỗi 404.
     * Route đã giới hạn {file} chỉ gồm chữ, số, dấu - và _ với đuôi .sql, nên tên file không thể chứa ../
     * để đọc file nằm ngoài thư mục sao lưu.
     */
    private function backupPath(string $file): string
    {
        $path = storage_path(self::FOLDER.'/'.$file);

        abort_unless(file_exists($path), 404);

        return $path;
    }

    /**
     * Ghi toàn bộ CSDL ra file .sql rồi trả về tên file, VD bloomie-20261016-153000.sql.
     * Ghi file bằng fopen, fwrite, fclose như bài ghi file của Lab 1; đọc dữ liệu bằng câu SQL như Lab 4.
     */
    private function createBackup(string $prefix): string
    {
        $folder = storage_path(self::FOLDER);

        if (! is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $fileName = $prefix.'-'.date('Ymd-His').'.sql';
        $file = fopen($folder.'/'.$fileName, 'w');

        // Đọc giờ của các cột TIMESTAMP theo giờ UTC, đầu file cũng đặt time_zone +00:00,
        // nên phục hồi ở máy nào thì giờ trong dữ liệu vẫn đúng
        DB::statement("SET time_zone = '+00:00'");

        fwrite($file, '-- Bản sao lưu CSDL '.DB::connection()->getDatabaseName().' của Bloomie, tạo lúc '.date('H:i:s d/m/Y')."\n");
        fwrite($file, "-- Phục hồi bằng trang Sao lưu dữ liệu, hoặc Import bằng phpMyAdmin, HeidiSQL, lệnh mysql\n\n");
        fwrite($file, "SET NAMES utf8mb4;\n");
        fwrite($file, "SET time_zone = '+00:00';\n");
        // Tắt kiểm tra khóa ngoại để tạo bảng, thêm dữ liệu theo thứ tự nào cũng được
        fwrite($file, "SET FOREIGN_KEY_CHECKS = 0;\n\n");

        // SHOW TABLES: mỗi dòng kết quả chỉ có 1 cột là tên bảng
        foreach (DB::select('SHOW TABLES') as $row) {
            $table = array_values((array) $row)[0];

            // Cấu trúc bảng: xóa bảng cũ rồi tạo lại đúng như kết quả của SHOW CREATE TABLE
            $create = (array) DB::select("SHOW CREATE TABLE `{$table}`")[0];
            fwrite($file, "DROP TABLE IF EXISTS `{$table}`;\n");
            fwrite($file, $create['Create Table'].";\n\n");

            // Dữ liệu: mỗi dòng của bảng thành một câu INSERT có đủ tên cột
            foreach (DB::table($table)->get() as $record) {
                $columns = [];
                $values = [];

                foreach ((array) $record as $column => $value) {
                    $columns[] = "`{$column}`";

                    // quote() của PDO bọc giá trị trong dấu nháy và thoát ký tự đặc biệt (dấu nháy, xuống dòng...);
                    // giá trị rỗng ghi là NULL
                    if ($value === null) {
                        $values[] = 'NULL';
                    } else {
                        $values[] = DB::getPdo()->quote($value);
                    }
                }

                fwrite($file, "INSERT INTO `{$table}` (".implode(', ', $columns).') VALUES ('.implode(', ', $values).");\n");
            }

            fwrite($file, "\n");
        }

        fwrite($file, "SET FOREIGN_KEY_CHECKS = 1;\n");
        fclose($file);

        return $fileName;
    }
}
