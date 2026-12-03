<?php
$pageTitle = "แบบฟอร์มสมัครสมาชิก | Peemapas";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="flex flex-col">
    <h1 class="text-4xl text-cyan-400">สมัครสมาชิกสระว่ายน้ำชลเดชน์</h1>
    <div>
        <?php
        function test_input($data) {
            $data = trim($data);
            $data = stripslashes($data);
            $data = htmlspecialchars($data);
            return $data;
        }
        $fullname = $email = $phone = $member_type = "";
        $fullnameErr = $emailErr = $phoneErr = $memberErr = "";    
        if ($_SERVER["REQUEST_METHOD"] == "POST") { 
            $fullname = test_input($_POST["fullname"]);
            $email = test_input($_POST["email"]);
            $phone = test_input($_POST["phone"]);
            $member_type = $_POST["member-type"];
            echo"ข้อมูลจากฟอร์ม<br>";
            echo"Fullname : $fullname <br>";
            echo"Email : $email <br>";
            echo"Phone : $phone <br>";
            echo"Member Type : $member_type <br>";
        } else { ?>

            <h2>แบบฟอร์มสมัครสมาชิกสระว่ายน้ำชลเดชน์</h2>
            <p><span class="error">* required field</span></p>
            
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="fullname">ชื่อ </label>
                <input type="text" id="fullname" name="fullname" placeholder="กรอกชื่อนามสกุล" required>
                <br>

                <label for="email">อีเมล </label>
                <input type="email" id="email" name="email" placeholder="กรอกอีเมล" required>
                <br>

                <label for="phone">เบอร์โทร </label>
                <input type="tel" id="phone" name="phone" placeholder="กรอกเบอร์โทร" required>
                <br>

                <label>ประเภทสมาชิก</label><br>
        
                <input type="radio" id="member-normal" name="member-type" value="2000" required>
                <label for="member-normal">ประเภทสมาชิกปกติ ปีละ 2,000 บาท</label><br>

                <input type="radio" id="member-vip" name="member-type" value="10000" required>
                <label for="member-vip">ประเภทสมาชิก VIP ปีละ 10,000 บาท</label>
                <br>

                <input type="submit" name="submit" value="Register"
                class="bg-cyan-600 border-6 border-double border-black" text-white rounded-md p-5 m-5>  
            </form>

        <?php } ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>