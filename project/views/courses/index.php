<?php require_once 'views/template/header.php'; ?>
    <h2>Courses List</h2>
    <div class="col-1 my-3">
        <a type="button" class="btn btn-primary nav-link active" href="index.php?route=courses/create">Add New</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>COURSE NAME</th>
                <th>CODE</th>
                <th>CREDITS</th>
                <th>LECTURER(S)</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (!empty($courses)) {
                foreach ($courses as $row) {
                    echo "
                <tr>
                    <th>{$row['id']}</th>
                    <td>{$row['course_name']}</td>
                    <td>{$row['course_code']}</td>
                    <td>{$row['credits']}</td>
                    <td>" . ($row['lecturer_names'] ?? 'N/A') . "</td>
                    <td>
                        <a class='btn btn-success' href='index.php?route=courses/edit&id={$row['id']}'>Edit</a>
                        <a class='btn btn-danger' href='index.php?route=courses/delete&id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this course?');\">Delete</a>
                    </td>
                </tr>
                ";
                }
            } else {
                 echo "<tr><td colspan='6' class='text-center'>No course data found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
<?php require_once 'views/template/footer.php'; ?>