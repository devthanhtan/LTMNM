# Quy tắc Giai đoạn 8 của đồ án Bloomie

Mục này ưu tiên hơn hướng dẫn Laravel Boost ở phần dưới. Khi hai bên mâu thuẫn, làm theo mục này.

Từ ngày 16/10/2026, đồ án được đơn giản hóa về mức kiến thức đã học của học phần Lập trình mã nguồn mở: Lab 1 đến Lab 7 và slide chương 2 đến chương 4. Nhóm phải giải thích được từng dòng khi vấn đáp, nên code viết mới hoặc sửa đều theo các quy tắc dưới đây. Các giai đoạn 8.0 đến 8.9 đã bỏ hết kỹ thuật thuộc danh sách "Không dùng" khỏi code; lịch sử và lý do ghi ở `docs/12-giai-doan-8-don-gian-hoa.md`.

## Được dùng

- **PHP:** lớp, interface, abstract, static, namespace; `if`, `switch`, `foreach`; toán tử `??`; hàm mũi tên `fn() =>`; constructor promotion; khai báo kiểu tham số và kiểu trả về.
- **Route:** route có tên và hàm `route()`, `prefix`, `middleware`, `Route::resource`, `whereNumber`, `where` với regex, route model binding kể cả `{product:slug}` và `{order:code}`.
- **Kiểm tra dữ liệu gửi lên:** `$request->validate()` hoặc Form Request chỉ gồm `authorize()`, `rules()`, `messages()`. Rule viết dạng chuỗi như `'required|in:cod,bank_transfer'` hoặc `'unique:users,email,'.$id`.
- **Blade:** `@extends`, `@section`, `@yield`, `@include`, `@push` và `@stack`, component ẩn danh `<x-...>` với `@props`, `@csrf`, `@method`, `@error`, `old()`, `@can`, thông báo flash `session('success')`.
- **CSDL:** Eloquent `where`, `orderBy`, `with()`, `paginate()`, `appends()` hoặc `withQueryString()`, `create()`, `update()`, `delete()`; quan hệ `hasMany`, `belongsTo`; `DB::table()`, `join`, `groupBy`, `having`, `DB::raw()`, `whereIn`, `pluck`; migration, factory, seeder viết kiểu Lab 6.
- **Phân quyền:** middleware `auth`, `admin`, `throttle`; Policy trả `true` hoặc `false`, controller gọi `abort_unless(..., 403)`.
- **Service:** chỉ giữ `CartService` và `OrderService`. Service báo lỗi bằng `throw new Exception('...')`, controller bắt bằng `try/catch` rồi trả `back()->withErrors([...])`.
- **JavaScript:** `getElementById`, `querySelector`, `addEventListener`, `fetch().then()` với `FormData` hoặc JSON, `createElement`, `textContent`, `setInterval`; thuộc tính `onclick`, `onsubmit="return confirm('...')"`, `onchange="this.form.submit()"`; thẻ `<script>` đặt cuối `<body>`.
- **Giao diện:** Bootstrap 5 và Bootstrap Icons qua CDN, chỉ dùng class và thuộc tính `data-bs-*` có sẵn; CSS thường trong `public/css`.
- **Ngoại lệ nhóm đã chọn giữ:** `DB::transaction` kèm `lockForUpdate` khi đặt hàng, hủy đơn, đổi trạng thái đơn và xác nhận thanh toán; cột `orders.checkout_token` UNIQUE chống đặt trùng đơn; Chart.js ở trang Tổng quan; ảnh QR của VietQR; 8 test PHPUnit của đề bài.

## Không dùng

- **PHP:** `enum`, trait tự viết, `match`, `?->`, `readonly`, tham số đặt tên như `attempts: 3`, PHPDoc array shape.
- **Eloquent:** accessor `Attribute`, scope `scopeX()`, `when()`, `whereHas`, `orWhereHas`, `withCount`, `withSum`, `hasManyThrough`, `withPivot`, `toggle()`, `orderByPivot`, `toBase()`, `createOrFirst`, `forceCreate`, sự kiện model, `Model::preventLazyLoading`.
- **Laravel khác:** View Composer, API Resource, `Rule::...`, `Password::min()`, `ValidationException::withMessages()`, `prepareForValidation()`, `after()`, `$errorBag`, `Response::deny()`, `Gate::inspect()`, `->can()` gắn trên route, `RateLimiter` tự viết, khóa session `->block()`, `shouldRenderJsonWhen`, `Storage` cho ảnh tải lên. Ảnh tải lên lưu bằng `$file->move(public_path('uploads/...'), $tenFile)` như bài tải file của Lab 1.
- **JavaScript:** `async` và `await`, `AbortController`, `history.pushState`, `localStorage`, đối tượng toàn cục `window.Bloomie`, GSAP, Lenis, Swiper, toast, hộp xác nhận tự dựng, hiệu ứng khi cuộn trang.
- **Công cụ:** không thêm thư viện mới; không dùng npm, Vite, Tailwind, Breeze, Jetstream, Livewire, jQuery.

## Dữ liệu, kiểm thử, trình bày

- `database/bloomie.sql`, tạo ở giai đoạn 8.1, là dữ liệu mẫu chính thức: tạo CSDL `websitethoitrang` với bảng mã `utf8mb4_unicode_ci` rồi Import bằng phpMyAdmin, HeidiSQL hoặc lệnh `mysql`, hoặc tải lên rồi phục hồi ở trang `/admin/sao-luu`. Không đưa lại quy tắc cũ "không gửi file .sql".
- Migration, factory, seeder vẫn giữ để chạy `php artisan migrate:fresh --seed` theo Lab 6 trên CSDL thử. Không chạy lệnh này vào CSDL nhóm đang dùng khi chưa hỏi.
- Chỉ giữ 8 test của đề bài, không thêm test khi nhóm chưa yêu cầu.
- Comment tiếng Việt ở đoạn logic quan trọng, không comment dòng hiển nhiên.
- Chữ trên giao diện, dữ liệu mẫu, thông báo lỗi là tiếng Việt có dấu. Tiền hiển thị bằng `format_vnd()`, dạng `350.000₫`.
- Khi liệt kê file đã sửa, ghi thành viên phụ trách: TV1 nền tảng và bảo mật, TV2 giao diện và trải nghiệm khách, TV3 nghiệp vụ mua hàng, TV4 quản trị và thống kê.

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.3. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This project uses PHPUnit. Create tests with `php artisan make:test --phpunit {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/phpunit` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
