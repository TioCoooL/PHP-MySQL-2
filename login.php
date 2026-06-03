<!DOCTYPE HTML>
<html>
    <head>
        <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
    </head>
    <body>
        <div class="w3-container w3-border w3-border-green w3-margin" style="width: 50%; margin-top: 50px;">
            <h3><b>Login</b></h3>
            <p>Please, Register or Login to our site first!</p>

            <form class="w3-container" action="login-process.php" method="POST">
                <div >
                    <label for="userId">User Id</label>
                    <input type="text" name="userId" class="w3-input w3-border" required>  
                </div>
                <div class="w3-padding-16">
                    <label for="passcode">Passcode</label>
                    <input type="password" name="passcode" class="w3-input w3-border" required>
                </div>
                <button class="w3-button w3-green w3-margin-bottom" type="submit">Signin</button>
            </form>
        </div>
    </body>
</html>