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
        $fullname = $email = $phone = $gender = $birth_date = $address = $emergency_phone = $member_type = "";
        $fullnameErr = $emailErr = $phoneErr = $genderErr = $birthDateErr = $addressErr = $emergencyPhoneErr = $memberTypeErr = "";
        $hasError = false;
        switch ($_SERVER["REQUEST_METHOD"]) {
            case "POST":
                if (empty($_POST["fullname"])) {
                    $fullnameErr = "กรุณากรอกชื่อ";
                    $hasError = true;
                } else {
                    $fullname = test_input($_POST["fullname"]);
                }

                if (empty($_POST["gender"])) {
                    $genderErr = "กรุณาเลือกเพศ";
                    $hasError = true;
                } else {
                    $gender = test_input($_POST["gender"]);
                }

                if (empty($_POST["birth-date"])) {
                    $birthDateErr = "กรุณาเลือกวันเกิด";
                    $hasError = true;
                } else {
                    $birth_date = test_input($_POST["birth-date"]);
                    $birthDate = DateTime::createFromFormat("Y-m-d", $birth_date);
                    $today = new DateTime("today");
                    if (!$birthDate || $birthDate->format("Y-m-d") !== $birth_date || $birthDate > $today) {
                        $birthDateErr = "วันเกิดไม่ถูกต้อง";
                        $hasError = true;
                    }
                }

                if (empty($_POST["email"])) {
                    $emailErr = "กรุณากรอกอีเมล";
                    $hasError = true;
                } else if (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
                    $emailErr = "รูปแบบอีเมลไม่ถูกต้อง";
                    $hasError = true;
                } else {
                    $email = test_input($_POST["email"]);
                }

                if (empty($_POST["phone"])) {
                    $phoneErr = "กรุณากรอกเบอร์โทร";
                    $hasError = true;
                } else if (!preg_match('/^[0-9]{9,10}$/', $_POST["phone"])) {
                    $phoneErr = "เบอร์โทรไม่ถูกต้อง";
                    $hasError = true;
                } else {
                    $phone = test_input($_POST["phone"]);
                }

                if (empty($_POST["address"])) {
                    $addressErr = "กรุณากรอกที่อยู่";
                    $hasError = true;
                } else {
                    $address = test_input($_POST["address"]);
                }

                if (empty($_POST["emergency-phone"])) {
                    $emergencyPhoneErr = "กรุณากรอกเบอร์โทรฉุกเฉิน";
                    $hasError = true;
                } else if (!preg_match('/^[0-9]{9,10}$/', $_POST["emergency-phone"])) {
                    $emergencyPhoneErr = "เบอร์โทรฉุกเฉินไม่ถูกต้อง";
                    $hasError = true;
                } else {
                    $emergency_phone = test_input($_POST["emergency-phone"]);
                }

                if (empty($_POST["member-type"])) {
                    $memberTypeErr = "กรุณาเลือกประเภทสมาชิก";
                    $hasError = true;
                } else {
                    $member_type = test_input($_POST["member-type"]);
                }
                if (!$hasError) {
                    echo"ข้อมูลจากฟอร์ม<br>";
                    echo"Fullname : $fullname <br>";
                    echo"Gender : $gender <br>";
                    echo"Birth Date : $birth_date <br>";
                    echo"Email : $email <br>";
                    echo"Phone : $phone <br>";
                    echo"Address : $address <br>";
                    echo"Emergency Phone : $emergency_phone <br>";
                    echo"Member Type : $member_type <br>";
                }
            default: ?>

            <h2>แบบฟอร์มสมัครสมาชิกสระว่ายน้ำชลเดชน์</h2>
            <p><span class="error">* จำเป็นต้องกรอก</span></p>
            
            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <label for="fullname">ชื่อ </label>
                <input type="text" id="fullname" name="fullname" placeholder="กรอกชื่อนามสกุล" value="<?php echo htmlspecialchars($fullname); ?>" required>
                <span class="error"><?php echo $fullnameErr; ?></span>
                <br>

                <label>เพศ</label><br>
                <input type="radio" id="gender-male" name="gender" value="ชาย" <?php if ($gender === "ชาย") echo "checked"; ?> required>
                <label for="gender-male">ชาย</label>
                <input type="radio" id="gender-female" name="gender" value="หญิง" <?php if ($gender === "หญิง") echo "checked"; ?>>
                <label for="gender-female">หญิง</label>
                <span class="error"><?php echo $genderErr; ?></span>
                <br>

                <label for="birth-date">วันเดือนปีเกิด </label>
                <input class="color-white" type="date" id="birth-date" name="birth-date" value="<?php echo htmlspecialchars($birth_date); ?>" max="<?php echo date('Y-m-d'); ?>" required>
                <span class="error"><?php echo $birthDateErr; ?></span>
                <br>

                <label for="email">อีเมล </label>
                <input type="email" id="email" name="email" placeholder="กรอกอีเมล" value="<?php echo htmlspecialchars($email); ?>" required>
                <span class="error"><?php echo $emailErr; ?></span>
                <br>

                <label for="phone">เบอร์โทร </label>
                <input class="color-white" type="tel" id="phone" name="phone" placeholder="กรอกเบอร์โทร" value="<?php echo htmlspecialchars($phone); ?>" required>
                <span class="error"><?php echo $phoneErr; ?></span>
                <br>

                <label for="address">ที่อยู่ </label>
                <textarea class="color-white" id="address" name="address" placeholder="บ้านเลขที่ หมู่ ถนน ตำบล อำเภอ จังหวัด รหัสไปรษณีย์" required><?php echo htmlspecialchars($address); ?></textarea>
                <span class="error"><?php echo $addressErr; ?></span>
                <br>

                <label for="emergency-phone">เบอร์โทรฉุกเฉิน </label>
                <input class="color-white" type="tel" id="emergency-phone" name="emergency-phone" placeholder="กรอกเบอร์โทรผู้ติดต่อฉุกเฉิน" value="<?php echo htmlspecialchars($emergency_phone); ?>" required>
                <span class="error"><?php echo $emergencyPhoneErr; ?></span>
                <br>

                <label>ประเภทสมาชิก</label><br>
        
                <input type="radio" id="member-normal" name="member-type" value="2000" <?php if ($member_type === "2000") echo "checked"; ?> required>
                <label for="member-normal">ประเภทสมาชิกปกติ ปีละ 2,000 บาท</label><br>
                
                <input type="radio" id="member-vip" name="member-type" value="10000" <?php if ($member_type === "10000") echo "checked"; ?>>
                <label for="member-vip">ประเภทสมาชิก VIP ปีละ 10,000 บาท</label>
                <span class="error"><?php echo $memberTypeErr; ?></span>
                <br>

                <input type="submit" name="submit" value="Register"
                    class="bg-cyan-600 border-4 border-double border-black text-white rounded-md p-5 m-5">
            </form>

        <?php } ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>