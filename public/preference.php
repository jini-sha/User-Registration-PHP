<?php
// session_start();  We strated session in header.php so no need

// Redirect if not logged in
// if (!isset($_SESSION['logged_in'])) {
//     header("Location: login.php");
//     exit();
// }

// If form is submitted, save theme in cookie
if (isset($_POST['theme'])) {
    setcookie('theme', $_POST['theme'], time() + 86400 * 30, '/'); // 30 days
    header("Location: preference.php"); // refresh page
    exit();
}

$currentTheme = $_COOKIE['theme'] ?? 'light_mode';
?>

<?php include '../includes/header.php'; ?>

<main>
    <h2>Choose Your Theme</h2>
    <form method="POST">
        <select name="theme">
            <option value="light_mode">Light Mode</option>
            <option value="dark_mode">Dark Mode</option>
        </select>
        <button type="submit">Save</button>
    </form>
</main>
<?php include '../includes/footer.php'; ?>
