<?php

include "db.php";

$message = "";

// Add or update student
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $department = trim($_POST["department"] ?? "");
    $year = (int)($_POST["year"] ?? 0);

    $id = (int)($_POST["id"] ?? 0);

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || $department === "" || $year < 1 || $year > 6) {

        $message = "Please enter valid student details.";

    } else {

        if ($id > 0) {

            $stmt = $conn->prepare(
                "UPDATE students SET name=?, email=?, department=?, year=? WHERE id=?"
            );

            $stmt->bind_param(
                "sssii",
                $name,
                $email,
                $department,
                $year,
                $id
            );

            $stmt->execute();
            $message = "Student updated successfully!";

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO students (name, email, department, year)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssi",
                $name,
                $email,
                $department,
                $year
            );

            $stmt->execute();
            $message = "Student added successfully!";
        }

        $stmt->close();
    }
}

// Delete student
if (isset($_GET["delete"])) {

    $id = (int)$_GET["delete"];

    if ($id > 0) {
        $stmt = $conn->prepare(
            "DELETE FROM students WHERE id=?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        header("Location: index.php?deleted=1");
        exit;
    }
}

if (isset($_GET["deleted"])) {
    $message = "Student deleted successfully!";
}

// Get student for editing
$editStudent = null;

if (isset($_GET["edit"])) {

    $id = (int)$_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM students WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $editStudent = $result->fetch_assoc();

    $stmt->close();
}

// Get all students
$result = $conn->query(
    "SELECT * FROM students ORDER BY id DESC"
);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CampusConnect</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

    <header>
        <h1>CampusConnect</h1>
        <p>Student Management System</p>
    </header>

    <main>

        <section class="card">

            <h2>
                <?php echo $editStudent ? "Edit Student" : "Add New Student"; ?>
            </h2>

            <?php if ($message != ""): ?>
                <p class="message">
                    <?php echo e($message); ?>
                </p>
            <?php endif; ?>

            <form method="POST" action="index.php">

                <input
                    type="hidden"
                    name="id"
                    value="<?php echo e($editStudent["id"] ?? ""); ?>"
                >

                <input
                    type="text"
                    name="name"
                    placeholder="Student Name"
                    value="<?php echo e($editStudent["name"] ?? ""); ?>"
                    required
                >

                <input
                    type="email"
                    name="email"
                    placeholder="Email Address"
                    value="<?php echo e($editStudent["email"] ?? ""); ?>"
                    required
                >

                <input
                    type="text"
                    name="department"
                    placeholder="Department"
                    value="<?php echo e($editStudent["department"] ?? ""); ?>"
                    required
                >

                <input
                    type="number"
                    name="year"
                    placeholder="Year"
                    min="1"
                    max="6"
                    value="<?php echo e($editStudent["year"] ?? ""); ?>"
                    required
                >

                <button type="submit">
                    <?php echo $editStudent ? "Update Student" : "Add Student"; ?>
                </button>

                <?php if ($editStudent): ?>
                    <a href="index.php" class="cancel">Cancel</a>
                <?php endif; ?>

            </form>

        </section>


        <section class="card">

            <h2>Student Records</h2>

            <table>

                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Year</th>
                    <th>Action</th>
                </tr>

                <?php while ($student = $result->fetch_assoc()): ?>

                <tr>

                    <td><?php echo e($student["id"]); ?></td>

                    <td><?php echo e($student["name"]); ?></td>

                    <td><?php echo e($student["email"]); ?></td>

                    <td><?php echo e($student["department"]); ?></td>

                    <td><?php echo e($student["year"]); ?></td>

                    <td>
                        <a href="index.php?edit=<?php echo e($student["id"]); ?>">
                            Edit
                        </a>

                        |

                        <a
                            href="index.php?delete=<?php echo e($student["id"]); ?>"
                            onclick="return confirm('Delete this student?')"
                        >
                            Delete
                        </a>
                    </td>

                </tr>

                <?php endwhile; ?>

            </table>

        </section>

    </main>

    <footer>
        <p>CampusConnect | Student Management System</p>
    </footer>

</body>

</html>

<?php
$conn->close();
?>
