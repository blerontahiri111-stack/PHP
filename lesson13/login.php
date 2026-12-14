
<?php include ('header.php'); ?>

<div class="d-flex justify-content-center align-items-center vh-100 bg-lightblue">

    <form action="" loginLogic="post" class="w-25">

        <h1 class="h3 mb-3 fw-normal">Please log in</h1>

        <label for="inputUsername">Username:</label>
        <input type="text" id="inputUsername" name="inputUsername" class="form-control mb-3" placeholder="Username">

        <label for="inputPassword">Password:</label>
        <input type="password" id="inputPassword" name="inputPassword" class="form-control mb-3" placeholder="Password">

        <button type="submit" class="btn btn-primary btn-lg">log in</button>

        <small>
            don't have an account  ?<a href ="signup.php">sign up</a></small>
        

    </form>

</div>

<?php include ('footer.php'); ?>