<section class="auth-card">
    <div class="auth-intro">
        <span class="logo-mark">SL</span>
        <h1>Student Registration</h1>
        <p>Create a student account to request equipment and track borrowing status.</p>
    </div>
    <form method="post" class="form-panel">
        <input type="hidden" name="action" value="register">
        <label>Full Name<input required name="name"></label>
        <label>Email<input required type="email" name="email"></label>
        <label>Password<input required type="password" name="password" minlength="6"></label>
        <label>Student Number<input required name="student_number"></label>
        <label>Course<input required name="course"></label>
        <label>Year<input required type="number" name="year" min="1" max="6"></label>
        <button class="btn primary" type="submit">Create Account</button>
        <p class="muted"><a href="index.php?page=login">Back to sign in</a></p>
    </form>
</section>
