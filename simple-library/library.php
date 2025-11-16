<!-- connect my sql -->
<?php
$host     = "127.0.0.1";
$user     = "root";
$password = "0113";                
$dbname   = "simple_library";

$conn = mysqli_connect($host, $user, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "<h3>Connected to database successfully.</h3><br>";

//INSERT SAMPLE DATA
mysqli_query($conn, "INSERT INTO authors (name) VALUES ('SUN TZU')");
$auth1_id = mysqli_insert_id($conn);

mysqli_query($conn, "INSERT INTO authors (name) VALUES ('Brianna Wiest')");
$auth2_id = mysqli_insert_id($conn);

mysqli_query($conn, "INSERT INTO authors (name) VALUES ('gibran khalil gibran')");
$auth3_id = mysqli_insert_id($conn);

echo "Inserted authors: SUN TZU (ID $auth1_id), Brianna Wiest (ID $auth2_id), Gibran Khalil Gibran (ID $auth3_id).<br>";

mysqli_query($conn, "INSERT INTO books (title, author_id, year) VALUES ('The art of war', $auth1_id, 2025)");
$book1_id = mysqli_insert_id($conn);

mysqli_query($conn, "INSERT INTO books (title, author_id, year) VALUES ('The mountain is you', $auth2_id, 2020)");
$book2_id = mysqli_insert_id($conn);

mysqli_query($conn, "INSERT INTO books (title, author_id, year) VALUES ('The prophet', $auth3_id, 1923)");
$book3_id = mysqli_insert_id($conn);

mysqli_query($conn, "INSERT INTO books (title, author_id, year) VALUES ('The MAdman', $auth3_id, 1918)");
$book4_id = mysqli_insert_id($conn);

mysqli_query($conn, "INSERT INTO books (title, author_id, year) VALUES ('The Broken Wings', $auth3_id, 1912)");
$book5_id = mysqli_insert_id($conn);

echo "Inserted sample books.<br><br>";

// 3)3. Fetch and print all books with their author names using a JOIN
echo "<h3>All books with their authors:</h3>";

$sql = "SELECT books.id, books.title, books.year, authors.name AS author_name
        FROM books
        INNER JOIN authors ON books.author_id = authors.id";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "Book: " . $row['title'] .
             " | Author: " . $row['author_name'] .
             " | Year: " . $row['year'] . "<br>";
    }
} else {
    echo "No books found.<br>";
}
echo "<br>";

// 4. Update a book title.
echo "<h3>Update a book title:</h3>";

$new_title = "IT (Updated)";
$sql = "UPDATE books SET title = '$new_title' WHERE id = $book3_id";

if (mysqli_query($conn, $sql)) {
    echo "Updated book ID $book3_id to: $new_title<br>";
} else {
    echo "Cannot update book title: " . mysqli_error($conn) . "<br>";
}
echo "<br>";

//5. Delete a book by ID.
echo "<h3>Delete a book:</h3>";

$book_to_delete = $book1_id;
$sql = "DELETE FROM books WHERE id = $book_to_delete";

if (mysqli_query($conn, $sql)) {
    echo "Deleted book with ID $book_to_delete<br>";
} else {
    echo "Cannot delete book: " . mysqli_error($conn) . "<br>";
}
echo "<br>";

//6. Fetch all authors with the number of books they have written (GROUP BY).
echo "<h3>Authors with number of books written:</h3>";

$sql = "SELECT authors.name, COUNT(books.id) AS books_written
        FROM authors
        LEFT JOIN books ON books.author_id = authors.id
        GROUP BY authors.id, authors.name";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "Author: " . $row['name'] .
             " | Books Written: " . $row['books_written'] . "<br>";
    }
} else {
    echo "No authors found.<br>";
}
echo "<br>";

// 7. Fetch all books for a specific author_id.
echo "<h3>Books by author ID $auth3_id:</h3>";

$sql = "SELECT title FROM books WHERE author_id = $auth3_id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "- " . $row['title'] . "<br>";
    }
} else {
    echo "No books found for this author.<br>";
}
echo "<br>";

mysqli_close($conn);
?>
