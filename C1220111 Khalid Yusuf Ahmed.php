<?php
// ---- PHP FORM HANDLING ----
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    function clean($data)
    {
        return htmlspecialchars(strtoupper(trim($data)));
    }

    $errors = [];
    $output = [];

    $first = clean($_POST['first_name'] ?? '');
    $middle = clean($_POST['middle_name'] ?? '');
    $last = clean($_POST['last_name'] ?? '');
    $pin = $_POST['pin_code'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $status = $_POST['marital_status'] ?? '';
    $school = $_POST['secondary_school'] ?? '';
    $birth = $_POST['place_of_birth'] ?? '';
    $res = $_POST['residency'] ?? '';
    $grad = $_POST['graduation_year'] ?? '';
    $sponsor = $_POST['sponsorship'] ?? '';
    $comment = $_POST['comment'] ?? '';
    $faculties = $_POST['faculties'] ?? [];

    if (empty($first) || empty($last))
        $errors[] = "First and Last name are required.";
    if (empty($gender))
        $errors[] = "Please select gender.";

    // Handle Select All Faculties
    $all_faculties = [
        "Faculty of Computing",
        "Faculty of Management Sciences",
        "Faculty of Medicine",
        "Faculty of Education",
        "Faculty of Law",
        "Faculty of Economics",
        "Faculty of Accountancy"
    ];

    if (in_array("All Faculties", $faculties)) {
        $faculties = $all_faculties;
    }

    // --- File upload ---
    $uploadDir = "uploads/";
    if (!file_exists($uploadDir))
        mkdir($uploadDir);
    $max = 2 * 1024 * 1024;

    $files = [
        'photo' => ['jpg', 'jpeg', 'png'],
        'sponsor_letter' => ['pdf'],
        'secondary_cert' => ['pdf'],
        'birth_cert' => ['pdf'],
        'fee_receipt' => ['pdf'],
        'cover_letter' => ['pdf']
    ];

    foreach ($files as $name => $types) {
        if (isset($_FILES[$name]) && $_FILES[$name]['error'] == 0) {
            $fn = basename($_FILES[$name]['name']);
            $ext = strtolower(pathinfo($fn, PATHINFO_EXTENSION));
            $size = $_FILES[$name]['size'];
            $tmp = $_FILES[$name]['tmp_name'];

            if (!in_array($ext, $types)) {
                $errors[] = "$fn has invalid file type.";
            } elseif ($size > $max) {
                $errors[] = "$fn exceeds 2MB limit.";
            } elseif (file_exists($uploadDir . $fn)) {
                $errors[] = "$fn already exists.";
            } else {
                move_uploaded_file($tmp, $uploadDir . $fn);
                $output[$name] = $fn;
            }
        }
    }

    if (empty($errors)) {
        echo "<h2>Registration Details Submitted Successfully</h2>";
        echo "<b>Name:</b> $first $middle $last<br>";
        echo "<b>Gender:</b> $gender<br>";
        echo "<b>Marital Status:</b> $status<br>";
        echo "<b>Pin Code:</b> $pin<br>";
        echo "<b>School:</b> $school<br>";
        echo "<b>Place of Birth:</b> $birth<br>";
        echo "<b>Residency:</b> $res<br>";
        echo "<b>Graduation Year:</b> $grad<br>";
        echo "<b>Sponsorship:</b> $sponsor<br>";
        echo "<b>Faculties:</b> " . implode(", ", $faculties) . "<br>";
        echo "<b>Comment:</b> $comment<br>";
        echo "<h4>Uploaded Files:</h4><ul>";
        foreach ($output as $key => $val)
            echo "<li>$key → $val</li>";
        echo "</ul>";
        exit;
    } else {
        echo "<div style='color:red'><ul>";
        foreach ($errors as $e)
            echo "<li>$e</li>";
        echo "</ul></div>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>University Registration Form</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            margin: 20px;
        }

        h2,
        h3 {
            text-align: center;
            color: darkred;
        }

        .container {
            border: 1px solid #999;
            padding: 15px;
            width: 90%;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            vertical-align: top;
            padding: 5px;
        }

        label {
            font-weight: bold;
            font-size: 14px;
        }

        input,
        select,
        textarea {
            margin: 3px;
            padding: 4px;
            border: 1px solid #888;
            border-radius: 3px;
        }

        textarea {
            width: 95%;
            height: 60px;
        }

        .buttons {
            text-align: center;
            margin-top: 10px;
        }

        button {
            padding: 6px 18px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
        }

        button[type="submit"] {
            background: #0066cc;
            color: #fff;
        }

        button[type="reset"] {
            background: #ddd;
        }
    </style>
</head>

<body>

    <h3>University Registration Form</h3>
    <div class="container">

        <form method="POST" enctype="multipart/form-data">
            <table>
                <tr>
                    <td width="50%">
                        <b>Registration form:</b><br>
                        <label>First name:</label>
                        <input type="text" name="first_name" required>
                        <label>Middle name:</label>
                        <input type="text" name="middle_name">
                        <br>
                        <label>Last name:</label>
                        <input type="text" name="last_name" required><br><br>

                        <b>Faculties</b><br>
                        <input type="checkbox" name="faculties[]" value="All Faculties">Select All Faculties<br>
                        <input type="checkbox" name="faculties[]" value="Faculty of Computing">Faculty of Computing<br>
                        <input type="checkbox" name="faculties[]" value="Faculty of Management Sciences">Faculty of
                        Management Sciences<br>
                        <input type="checkbox" name="faculties[]" value="Faculty of Medicine">Faculty of Medicine<br>
                        <input type="checkbox" name="faculties[]" value="Faculty of Education">Faculty of Education<br>
                        <input type="checkbox" name="faculties[]" value="Faculty of Law">Faculty of Law<br>
                        <input type="checkbox" name="faculties[]" value="Faculty of Economics">Faculty of Economics<br>
                        <input type="checkbox" name="faculties[]" value="Faculty of Accountancy">Faculty of
                        Accountancy<br>
                        <br>

                        <b>Attach your passport size photo (max 2MB only jpg/png):</b>
                        <input type="file" name="photo" accept=".jpg,.jpeg,.png"><br><br>

                        <b>Upload secondary certificate (pdf):</b>
                        <input type="file" name="secondary_cert" accept=".pdf"><br>
                        <b>Upload birth certificate (pdf):</b>
                        <input type="file" name="birth_cert" accept=".pdf"><br>
                        <b>Upload registration fee receipt (pdf):</b>
                        <input type="file" name="fee_receipt" accept=".pdf"><br>
                        <b>Upload cover letter (pdf):</b>
                        <input type="file" name="cover_letter" accept=".pdf"><br>
                    </td>

                    <td width="50%">
                        <label>Pin code:</label>
                        <input type="text" name="pin_code" pattern="[0-9]{4,6}"><br>
                        <label>Gender:</label>
                        <input type="radio" name="gender" value="Male">Male
                        <input type="radio" name="gender" value="Female">Female<br>

                        <label>Marital status:</label>
                        <input type="radio" name="marital_status" value="Single">Single
                        <input type="radio" name="marital_status" value="Married">Married<br>

                        <label>Secondary school:</label>
                        <select name="secondary_school">
                            <option>Imam Shafie</option>
                            <option>Al-Azhar</option>
                            <option>Abu Huraira</option>
                        </select><br>

                        <label>Place of birth:</label>
                        <select name="place_of_birth">
                            <option>Mogadishu</option>
                            <option>Hargeisa</option>
                            <option>Baidoa</option>
                        </select><br>

                        <label>Residencies:</label>
                        <select name="residency">
                            <option>Warta Nabadda</option>
                            <option>Hodan</option>
                            <option>Yaqshid</option>
                        </select><br>

                        <label>Graduation Year:</label>
                        <input type="date" name="graduation_year"><br>

                        <label>Sponsorship:</label>
                        <input type="radio" name="sponsorship" value="Yes">Yes
                        <input type="radio" name="sponsorship" value="No">No<br>

                        <b>Upload sponsor letter (pdf):</b>
                        <input type="file" name="sponsor_letter" accept=".pdf"><br><br>

                        <label>Please provide suggestion or comment:</label><br>
                        <textarea name="comment" placeholder="Sir/Madam"></textarea>
                    </td>
                </tr>
            </table>

            <div class="buttons">
                <button type="reset">Clear form</button>
                <button type="submit">Register</button>
            </div>
        </form>
    </div>
</body>

</html>