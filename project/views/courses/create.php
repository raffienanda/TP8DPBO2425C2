<?php require_once 'views/template/header.php'; ?>
<div class="col-lg-8 m-auto">
    <form method="post" action="index.php?route=courses/store">
        <br><br>
        <div class="card">
            <div class="card-header bg-primary">
                <h1 class="text-white text-center"> Create Course</h1>
            </div><br>

            <label> COURSE NAME: </label>
            <input type="text" name="course_name" class="form-control" required> <br>

            <label> COURSE CODE: </label>
            <input type="text" name="course_code" class="form-control" required> <br>

            <label> CREDITS: </label>
            <input type="number" name="credits" class="form-control" required min="1" max="6"> <br>
            
            <button class="btn btn-success" type="submit" name="submit">Submit </button><br>
            <a class="btn btn-info" type="submit" name="cancel" href="index.php?route=courses"> Cancel </a><br>

        </div>
    </form>
</div>
<?php require_once 'views/template/footer.php'; ?>