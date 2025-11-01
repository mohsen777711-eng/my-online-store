<?php
include_once 'header.php';
include_once 'auth_functions.php';

// إذا كان المستخدم مسجل دخول بالفعل، توجيهه إلى الصفحة الرئيسية
if (isLoggedIn()) {
    header('Location: products.php');
    exit();
}

// تحديد الصفحة الحالية
$page = isset($_GET['page']) ? $_GET['page'] : 'login';

// معالجة نموذج تسجيل الدخول
$login_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $result = loginUser($email, $password);
    if ($result['success']) {
        header('Location: products.php');
        exit();
    } else {
        $login_error = $result['message'];
    }
}

// معالجة نموذج التسجيل
$register_error = '';
$register_success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    
    // التحقق من كلمات المرور
    if ($password !== $confirm_password) {
        $register_error = 'كلمات المرور غير متطابقة';
    } else {
        $result = registerUser($email, $password, $full_name, $phone);
        if ($result['success']) {
            $register_success = $result['message'];
            // إعادة توجيه بعد التسجيل الناجح
            echo "<script>
                    setTimeout(function() { 
                        window.location.href = 'products.php'; 
                    }, 1500);
                  </script>";
        } else {
            $register_error = $result['message'];
        }
    }
}
?>

<section class="auth-page">
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">الرئيسية</a> /
            <span><?php echo $page === 'register' ? 'إنشاء حساب' : 'تسجيل الدخول'; ?></span>
        </div>
        
        <!-- أزرار التبديل بين الصفحات -->
        <div class="auth-tabs">
            <a href="login.php?page=login" class="auth-tab <?php echo $page === 'login' ? 'active' : ''; ?>">
                تسجيل الدخول
            </a>
            <a href="login.php?page=register" class="auth-tab <?php echo $page === 'register' ? 'active' : ''; ?>">
                إنشاء حساب جديد
            </a>
        </div>
        
        <div class="auth-container">
            <?php if ($page === 'login'): ?>
                <!-- تسجيل الدخول -->
                <div class="auth-form active">
                    <h2>تسجيل الدخول</h2>
                    <?php if ($login_error): ?>
                        <div class="alert error"><?php echo $login_error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <input type="hidden" name="login" value="1">
                        <div class="form-group">
                            <label for="login_email">البريد الإلكتروني</label>
                            <input type="email" id="login_email" name="email" required 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="login_password">كلمة المرور</label>
                            <input type="password" id="login_password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">تسجيل الدخول</button>
                    </form>
                    
                    <div class="auth-switch">
                        <p>ليس لديك حساب؟ <a href="login.php?page=register">إنشاء حساب جديد</a></p>
                    </div>
                </div>
                
            <?php else: ?>
                <!-- إنشاء حساب جديد -->
                <div class="auth-form active">
                    <h2>إنشاء حساب جديد</h2>
                    <?php if ($register_error): ?>
                        <div class="alert error"><?php echo $register_error; ?></div>
                    <?php endif; ?>
                    <?php if ($register_success): ?>
                        <div class="alert success"><?php echo $register_success; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <input type="hidden" name="register" value="1">
                        <div class="form-group">
                            <label for="register_name">الاسم الكامل</label>
                            <input type="text" id="register_name" name="full_name" required 
                                   value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="register_email">البريد الإلكتروني</label>
                            <input type="email" id="register_email" name="email" required 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="register_phone">رقم الهاتف</label>
                            <input type="tel" id="register_phone" name="phone" 
                                   value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="register_password">كلمة المرور</label>
                            <input type="password" id="register_password" name="password" required minlength="6">
                            <small>كلمة المرور يجب أن تكون 6 أحرف على الأقل</small>
                        </div>
                        <div class="form-group">
                            <label for="register_confirm_password">تأكيد كلمة المرور</label>
                            <input type="password" id="register_confirm_password" name="confirm_password" required>
                        </div>
                        <button type="submit" class="btn btn-secondary">إنشاء حساب</button>
                    </form>
                    
                    <div class="auth-switch">
                        <p>لديك حساب بالفعل؟ <a href="login.php?page=login">تسجيل الدخول</a></p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include_once 'footer.php'; ?>