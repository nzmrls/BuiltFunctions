<?php
$school = "HOLY ANGEL UNIVERSITY";
$studentName = "Enzo Sebastian D. Morales";
$text = "  My Department is School of Computing  ";
$replaceText = "I am a Web Development Student";

$sample = "PHP Strings";
$password = "Random123";
$email = "edmorales@student.hau.edu.ph";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Built-in Functions</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<h1>PHP Built-in Functions</h1>

<h2>Changing the Case of Characters</h2>
<table>
    <tr>
        <td class="label">Lowercase</td>
        <td><?php echo strtolower($school); ?></td>
    </tr>
    <tr>
        <td class="label">Uppercase</td>
        <td><?php echo strtoupper($school); ?></td>
    </tr>
    <tr>
        <td class="label">Capitalize</td>
        <td><?php echo ucwords(strtolower($school)); ?></td>
    </tr>
</table>

<h2>Counting Characters and Words</h2>
<table>
    <tr>
        <td class="label">Number of Characters</td>
        <td><?php echo strlen($studentName); ?></td>
    </tr>
    <tr>
        <td class="label">Number of Words</td>
        <td><?php echo str_word_count($studentName); ?></td>
    </tr>
</table>

<h2>Removing and Replacing Characters</h2>
<table>
    <tr>
        <td class="label">Remove whitespaces from left</td>
        <td><?php echo ltrim($text); ?></td>
    </tr>
    <tr>
        <td class="label">Remove whitespaces from right</td>
        <td><?php echo rtrim($text); ?></td>
    </tr>
    <tr>
        <td class="label">Remove whitespace from left and right</td>
        <td><?php echo trim($text); ?></td>
    </tr>
    <tr>
        <td class="label">String replace</td>
        <td><?php echo str_replace("PHP", "Java", $replaceText); ?></td>
    </tr>
    <tr>
        <td class="label">String ireplace</td>
        <td><?php echo str_ireplace("php", "Python", $replaceText); ?></td>
    </tr>
    <tr>
        <td class="label">String Repeat</td>
        <td><?php echo str_repeat("PHP ", 5); ?></td>
    </tr>
</table>

<h2>Other Built-in Functions</h2>
<table>
    <tr>
        <td class="label">Substring</td>
        <td><?php echo substr($studentName, 0, 4); ?></td>
    </tr>
    <tr>
        <td class="label">String Length</td>
        <td><?php echo strlen($sample); ?></td>
    </tr>
    <tr>
        <td class="label">Find Position (strpos)</td>
        <td><?php echo strpos($sample, "PHP"); ?></td>
    </tr>
    <tr>
        <td class="label">String Shuffle</td>
        <td><?php echo str_shuffle($sample); ?></td>
    </tr>
    <tr>
        <td class="label">Word Wrap</td>
        <td><?php echo wordwrap($sample, 8, "<br>"); ?></td>
    </tr>
    <tr>
        <td class="label">MD5 Hash</td>
        <td><?php echo md5($password); ?></td>
    </tr>
    <tr>
        <td class="label">SHA1 Hash</td>
        <td><?php echo sha1($password); ?></td>
    </tr>
    <tr>
        <td class="label">HTML Special Chars</td>
        <td><?php echo htmlspecialchars("<b>Enzo Morales</b>"); ?></td>
    </tr>
    <tr>
        <td class="label">Email Validation</td>
        <td>
            <?php
            echo filter_var($email, FILTER_VALIDATE_EMAIL)
                ? "Valid Email"
                : "Invalid Email";
            ?>
        </td>
    </tr>
</table>
<?php include 'include/footer.php'; ?>
</body>
</html>
