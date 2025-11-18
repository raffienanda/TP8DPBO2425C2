<?php require_once 'views/template/header.php'; ?>
    <h2>Lecture List</h2>
    <div class="col-1 my-3">
        <a type="button" class="btn btn-primary nav-link active" href="index.php?route=lecturers/create">Add New</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>NAME</th>
                <th>NIDN</th>
                <th>PHONE</th>
                <th>JOIN DATE</th>
                <th>ACTIONS</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($lecturers as $row) {
                echo "
            <tr>
                <th>{$row['id']}</th>
                <td>{$row['name']}</td>
                <td>{$row['nidn']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['join_date']}</td>
                <td>
                    <a class='btn btn-success' href='index.php?route=lecturers/edit&id={$row['id']}'>Edit</a>
                    <a class='btn btn-danger' href='index.php?route=lecturers/delete&id={$row['id']}' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini?');\">Delete</a>
                </td>
            </tr>
            ";
            }
            ?>
        </tbody>
    </table>
<?php require_once 'views/template/footer.php'; ?>