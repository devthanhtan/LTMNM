/**
 * BLOOMIE · search.js · Gợi ý sản phẩm khi gõ vào ô tìm kiếm trên header · [TV2]
 *
 * Giống bài tìm kiếm AJAX của Lab 3: mỗi lần gõ thì gọi fetch tới API, nhận JSON { items, total, all_url }
 * rồi dựng danh sách kết quả. Dựng bằng createElement và textContent (không ghép chuỗi HTML)
 * để tên sản phẩm không thể chèn mã HTML hay JavaScript vào trang.
 */
let searchInput = document.getElementById('headerSearch');
let searchResults = document.getElementById('searchResults');

if (searchInput) {
    searchInput.addEventListener('input', function () {
        let keyword = searchInput.value.trim();

        // Dưới 2 ký tự thì kết quả quá rộng, chưa cần gợi ý
        if (keyword.length < 2) {
            searchResults.innerHTML = '';
            return;
        }

        fetch(searchInput.getAttribute('data-suggest-url') + '?q=' + encodeURIComponent(keyword))
            .then(res => res.json())
            .then(data => {
                searchResults.innerHTML = '';

                if (data.items.length === 0) {
                    let empty = document.createElement('li');
                    empty.className = 'search-results__empty';
                    empty.textContent = 'Không tìm thấy sản phẩm phù hợp.';
                    searchResults.appendChild(empty);
                    return;
                }

                data.items.forEach(item => {
                    let link = document.createElement('a');
                    link.className = 'search-result';
                    link.href = item.url;

                    let image = document.createElement('img');
                    image.className = 'search-result__thumb';
                    image.src = item.image;
                    image.alt = '';

                    let name = document.createElement('span');
                    name.className = 'search-result__name';
                    name.textContent = item.name;

                    let price = document.createElement('span');
                    price.className = 'search-result__price';
                    price.textContent = item.price;

                    let body = document.createElement('span');
                    body.className = 'search-result__body';
                    body.appendChild(name);
                    body.appendChild(price);

                    link.appendChild(image);
                    link.appendChild(body);

                    let row = document.createElement('li');
                    row.appendChild(link);
                    searchResults.appendChild(row);
                });

                // Dòng cuối: link sang trang danh sách với đầy đủ kết quả
                let allLink = document.createElement('a');
                allLink.className = 'link-underline';
                allLink.href = data.all_url;
                allLink.textContent = 'Xem tất cả ' + data.total + ' kết quả';

                let lastRow = document.createElement('li');
                lastRow.appendChild(allLink);
                searchResults.appendChild(lastRow);
            })
            .catch(() => {
                searchResults.innerHTML = '';
            });
    });
}
