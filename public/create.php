<?php
if (isset($_POST['submit'])) {
    require "config.php";
    require "functions.php";
    try{
        $conection = new PDO($dsn,$username,$password,$options);

        $new_user = array(
            "super_name" => $_POST['super_name'],
            "first_name" => $_POST['first_name'],
            "last_name" => $_POST['last_name'],
            "city" => $_POST['city'],
            "zipcode" => $_POST['zipcode'],
            "powers" => $_POST['powers'],
            "weakness" => $_POST['weakness'],
            "phone" => $_POST['phone'],
            "email" => $_POST['email'],
            "avatar" => $_POST['avatar'],
            "tags" => $_POST['tags'],
            "rating" => $_POST['rating'],
            "threat_level" => $_POST['threat_level'],
            "created_at" => $_POST['created_at']
        );
        $sql = sprintf(
            "INSERT INTO %s (%s) values (%s)",
            "users",
            implode(", ", array_keys($new_user)),
            ":" . implode(", :", array_keys($new_user))
        );

        $statement = $connection->prepare($sql);
        $statement ->execute($new_user);
    } catch(PDOException $error) {
        echo $sql . "<br>" . $error->getMessage();
    }
}
?>
<?php include "includes/header.php"; ?>
<?php if (isset($_POST['submit'])&& $statment){ ?>
<?php echo escape($_POST['first_name']); ?>
<?php } ?>

<h2>Add a user</h2>

<form action="post">
    <label for="super_name">Super Hero Name</label>
    <input type="text" name="super_name" id="super_name">
    <label for="first_name">First Name:</label>
    <input type="text" name="first_name" id="first_name">
    <label for="last_name">Last Name</label>
    <input type="text" name="last_name" id="last_name">
    <label for="city">City:</label>
    <input type="text" name="city" id="city">
    <label for="zipcode">Zip Code</label>
    <input type="text" name="zipcode" id="zipcode">
    <label for="powers">powers</label>
    <input type="text" name="powers" id="powers">
    <label for="weakness">weakness</label>
    <input type="text" name="weakness" id="weakness">
    <label for="phone">phone</label>
    <input type="text" name="phone" id="phone">
    <label for="email">email</label>
    <input type="text" name="email" id="email">
    <label for="tags">Tags</label>
    <input type="text" name="tags" id="tags">
    <label for="rating">rating</label>
    <input type="text" name="rating" id="rating">
    <label for="threat_level">threat level</label>
    <input type="text" name="threat_level" id="threat_level">
    <input type="submit" value="Submit">
</form>
<a href="index.php">Back to home</a>

<?php include "includes/footer.php" ?>
