const form = document.getElementById("searchForm");
const results = document.getElementById("results");

if (form) {
    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const keyword = document.getElementById("keyword").value.trim();

        if (keyword === "") {
            alert("Please enter a keyword.");
            return;
        }

        results.innerHTML = "<p>Loading...</p>";

        fetch("api/search_books.php?keyword=" + encodeURIComponent(keyword))
            .then(res => res.json())
            .then(data => {
                results.innerHTML = "";

                if (!data.items || data.items.length === 0) {
                    results.innerHTML = "<p>No books found.</p>";
                    return;
                }

                data.items.forEach(book => {
                    results.innerHTML += `
                        <div class="book-card">
                            <img src="${book.cover}" alt="Book Cover">
                            <h3>${book.title}</h3>
                            <p><strong>Author:</strong> ${book.author}</p>
                            <p><strong>Year:</strong> ${book.year}</p>

                            <a class="details-btn" href="book_details.php?id=${encodeURIComponent(book.book_id)}&title=${encodeURIComponent(book.title)}&author=${encodeURIComponent(book.author)}&cover=${encodeURIComponent(book.cover)}">
                                View Details
                            </a>

                            <button onclick="addFavorite(
                                '${escapeText(book.book_id)}',
                                '${escapeText(book.title)}',
                                '${escapeText(book.author)}',
                                '${escapeText(book.cover)}'
                            )">
                                Add Favorite
                            </button>
                        </div>
                    `;
                });
            })
            .catch(error => {
                console.error("Search error:", error);
                results.innerHTML = "<p>Error loading books.</p>";
            });
    });
}

function escapeText(text) {
    return String(text || "")
        .replace(/\\/g, "\\\\")
        .replace(/'/g, "\\'")
        .replace(/"/g, "&quot;")
        .replace(/\n/g, " ");
}

function addFavorite(book_id, title, author, cover) {
    const formData = new FormData();

    formData.append("book_id", book_id);
    formData.append("title", title);
    formData.append("author", author);
    formData.append("cover", cover);

    fetch("api/add_favorite.php", {
        method: "POST",
        body: formData
    })
        .then(res => res.json())
        .then(data => alert(data.message))
        .catch(error => {
            console.error("Favorite error:", error);
            alert("Failed to add favorite.");
        });
}