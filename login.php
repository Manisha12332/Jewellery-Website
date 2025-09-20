<?php include 'header.php'; ?>

<div class="container">
    <div class="row">
        <div class="formBoxx">
            <p class="formTitle">Login</p>

            <div class="formEle">
                <input type="email" placeholder=" Email">
            </div>
            <div class="formEle">
                <input type="password" placeholder="Password">
            </div>

            <div class="formEle form-remember-forgot">
                <div class="remember">
                    <input type="checkbox" id="rememberMe">
                    <label for="rememberMe">Remember me</label>
                </div>
                <a href="forgot-password.php" class="forgotLink">Forgot Password?</a>
            </div>


            <div class="formEle">
                <button class="loginBtn">LOG IN</button>
            </div>

            <div class="formEle">
                <p class="divider">OR</p>
            </div>

            <div class="formEle">
                <p>Don't have an account?</p>
                <a href="sign-up.php" class="now">Sign up now</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>