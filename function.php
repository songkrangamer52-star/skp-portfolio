<?php
session_start();

header('Content-Type: application/json');

include "conn.php";


if (isset($_POST['check_pledge_id'])) {

    $pledge_id = $_POST['pledge_id'] ?? null;

    $stmt = $db->prepare("SELECT 1 FROM tbl_pledge WHERE pledge_id = :pledge_id");
    $stmt->execute([':pledge_id' => $pledge_id]);

    echo json_encode([
        'exists' => $stmt->fetch() ? true : false
    ]);
    exit;
}

if (isset($_POST['login'])) {
    $res_data = [];

    $username = trim($_POST['login-username']);
    $password = trim($_POST['login-pass']);

    $select_emp = $db->prepare('SELECT emp_id, emp_name, emp_username, emp_password, emp_role, emp_time_stamp, emp_img 
                                FROM tbl_employee 
                                WHERE emp_username = :username AND emp_password = :password');

    if ($select_emp->execute([
        'username' => $username,
        'password' => $password
    ])) {
        if ($select_emp->rowCount() != 0) {
            $emp = $select_emp->fetch(PDO::FETCH_ASSOC);

            $_SESSION['log_id']   = $emp['emp_id'];
            $_SESSION['log_type'] = 'employee';

            $res_data = [
                'msg_res' => 'employee',
                'data'    => $emp
            ];
        } else {
            $res_data = [
                'msg_res' => 'null', // ไม่พบข้อมูลพนักงาน
                'data'    => ''
            ];
        }
    } else {
        $res_data = [
            'msg_res' => 'error',
            'data'    => ''
        ];
    }

    echo json_encode($res_data);
}


//พนักงาน EMPLOYEE-------------------------------------------------------------------------------------------------------->

if (isset($_POST['add_employee']) && $_POST['add_employee'] === 'qwra_pentor@#1$o') {
    $res_data = [];
    date_default_timezone_set('Asia/Bangkok');

    $upload_datetime = date('Y-m-d H:i:s');
    $img_path = '../img/img_emp/';
    $new_img_name = '';

    // ตรวจสอบไฟล์ภาพ
    if (!empty($_FILES['emp_img']['name'])) {
        $img_name = $_FILES['emp_img']['name'];
        $arrimage = ['image/jpg', 'image/png', 'image/gif', 'image/jpeg'];

        if (in_array($_FILES['emp_img']['type'], $arrimage)) {
            $file_ext = pathinfo($img_name, PATHINFO_EXTENSION);
            $base_name = pathinfo($img_name, PATHINFO_FILENAME);
            $new_img_name = $img_name;
            $counter = 1;

            while (file_exists($img_path . $new_img_name)) {
                $new_img_name = $base_name . '_' . $counter . '.' . $file_ext;
                $counter++;
            }

            if (!move_uploaded_file($_FILES['emp_img']['tmp_name'], $img_path . $new_img_name)) {
                echo json_encode(['msg_res' => 'up_fail']);
                exit;
            }
        } else {
            echo json_encode(['msg_res' => 'type_fail']);
            exit;
        }
    } else {
        $new_img_name = $_POST['current_image'] ?? '';
    }

    // เพิ่มข้อมูลพนักงาน
    try {
        $insert_data = $db->prepare('INSERT INTO tbl_employee 
            (emp_name, emp_username, emp_password, emp_role, emp_time_stamp, emp_img)
            VALUES (:emp_name, :emp_username, :emp_password, :emp_role, :emp_time_stamp, :emp_img)');

        $insert_success = $insert_data->execute([
            'emp_name'       => $_POST['emp_name'],
            'emp_username'   => $_POST['emp_username'],
            'emp_password'   => $_POST['emp_password'],
            'emp_role'       => $_POST['emp_role'],
            'emp_time_stamp' => $upload_datetime,
            'emp_img'        => $new_img_name
        ]);

        if ($insert_success) {
            $res_data = [
                'msg_res' => 'success',
                'data'    => ''
            ];
        } else {
            $res_data = ['msg_res' => 'error'];
        }
    } catch (PDOException $e) {
        $res_data = [
            'msg_res' => 'error',
            'error'   => $e->getMessage()
        ];
    }

    echo json_encode($res_data);
}


//ลูกค้า CUSTOMER-------------------------------------------------------------------------------------------------------->

if (isset($_POST['add_customer'])) {
    $res_data = [];
    date_default_timezone_set('Asia/Bangkok');
    $cus_mark = $_POST['cus_mark'];
    if ($cus_mark == 1) {
        $cus_problem = $_POST['cus_problem'];
    } else {
        $cus_problem = !empty($_POST['cus_problem']) ? $_POST['cus_problem'] : "-";
    }

    if ($cus_mark == 1 && $cus_problem != "-") {
        $cus_time_problem = date('Y-m-d H:i:s');
    } else {
        $cus_time_problem = NULL;
    }

    $upload_datetime = date('Y-m-d H:i:s');
    $img_path = '../img/img_cus/';
    $new_img_name = '';

    // ตรวจสอบไฟล์ภาพ
    if (!empty($_FILES['cus_image']['name'])) {
        $img_name = $_FILES['cus_image']['name'];
        $arrimage = ['image/jpg', 'image/png', 'image/gif', 'image/jpeg'];

        if (in_array($_FILES['cus_image']['type'], $arrimage)) {
            $file_ext = pathinfo($img_name, PATHINFO_EXTENSION);
            $base_name = pathinfo($img_name, PATHINFO_FILENAME);
            $new_img_name = $img_name;
            $counter = 1;

            while (file_exists($img_path . $new_img_name)) {
                $new_img_name = $base_name . '_' . $counter . '.' . $file_ext;
                $counter++;
            }

            if (!move_uploaded_file($_FILES['cus_image']['tmp_name'], $img_path . $new_img_name)) {
                echo json_encode(['msg_res' => 'up_fail']);
                exit;
            }
        } else {
            echo json_encode(['msg_res' => 'type_fail']);
            exit;
        }
    } else {
        $new_img_name = $_POST['current_image'] ?? '';
    }

    // เพิ่มข้อมูลลูกค้า
    try {
        $insert_data = $db->prepare('INSERT INTO tbl_customer 
            (cus_fname, cus_lname, cus_card_id, cus_phone, cus_image, cus_status, cus_mark, cus_problem, cus_time_problem, cus_address, cus_province, cus_district, cus_subdistrict)
            VALUES (:cus_fname, :cus_lname, :cus_card_id, :cus_phone, :cus_image, :cus_status, :cus_mark, :cus_problem, :cus_time_problem, :cus_address, :cus_province, :cus_district, :cus_subdistrict)');

        $insert_success = $insert_data->execute([
            'cus_fname'        => $_POST['cus_fname'],
            'cus_lname'        => $_POST['cus_lname'],
            'cus_card_id'      => $_POST['cus_card_id'],
            'cus_phone'        => $_POST['cus_phone'],
            'cus_image'        => $new_img_name,
            'cus_status'       => $_POST['cus_status'],
            'cus_mark'         => $cus_mark,
            'cus_problem'      => $cus_problem,
            'cus_time_problem' => $cus_time_problem,
            'cus_address'      => $_POST['cus_address'],
            'cus_province'     => $_POST['cus_province'],
            'cus_district'     => $_POST['cus_district'],
            'cus_subdistrict'  => $_POST['cus_subdistrict']
        ]);

        if ($insert_success) {
            $cus_id = $db->lastInsertId();
            $res_data = [
                'msg_res' => 'success',
                'cus_id' => $cus_id
            ];
        } else {
            $res_data = ['msg_res' => 'error'];
        }
    } catch (PDOException $e) {
        $res_data = [
            'msg_res' => 'error',
            'error' => $e->getMessage()
        ];
    }

    echo json_encode($res_data);
}

//สินค้า PRODUCT-------------------------------------------------------------------------------------------------------->

if (isset($_POST['add_product'])) {
    $res_data = [];
    date_default_timezone_set('Asia/Bangkok');

    $pro_cost_end = !empty($_POST['pro_cost_end']) ? $_POST['pro_cost_end'] : NULL;

    $pro_brand = $_POST['pro_brand'];
    $pro_version_mark = $_POST['pro_version_mark'];

    if ($pro_brand == 1) {
        $pro_name_brand = $_POST['pro_name_brand'];
    } else {
        $pro_name_brand = !empty($_POST['pro_name_brand']) ? $_POST['pro_name_brand'] : "-";
    }

    if ($pro_version_mark == 1) {
        $pro_version = $_POST['pro_version'];
    } else {
        $pro_version = !empty($_POST['pro_version']) ? $_POST['pro_version'] : "-";
    }

    $upload_datetime = date('Y-m-d H:i:s');
    $img_path = '../img/img_pro/';
    $new_img_name = '';

    // ตรวจสอบไฟล์ภาพ
    if (!empty($_FILES['pro_img_id']['name'])) {
        $img_name = $_FILES['pro_img_id']['name'];
        $arrimage = ['image/jpg', 'image/png', 'image/gif', 'image/jpeg'];

        if (in_array($_FILES['pro_img_id']['type'], $arrimage)) {
            $file_ext = pathinfo($img_name, PATHINFO_EXTENSION);
            $base_name = pathinfo($img_name, PATHINFO_FILENAME);
            $new_img_name = $img_name;
            $counter = 1;

            while (file_exists($img_path . $new_img_name)) {
                $new_img_name = $base_name . '_' . $counter . '.' . $file_ext;
                $counter++;
            }

            if (!move_uploaded_file($_FILES['pro_img_id']['tmp_name'], $img_path . $new_img_name)) {
                echo json_encode(['msg_res' => 'up_fail']);
                exit;
            }
        } else {
            echo json_encode(['msg_res' => 'type_fail']);
            exit;
        }
    } else {
        $new_img_name = $_POST['current_image'] ?? '';
    }

    // เพิ่มข้อมูลสินค้า
    try {
        $insert_data = $db->prepare('INSERT INTO tbl_product 
            (pro_type_id, pro_detail, pro_day_in, pro_cost_end, pro_cost, pro_quantity, pro_img_id, pro_status, pro_condition, pro_defect_detail, pro_brand, pro_name_brand, pro_version_mark, pro_version , pro_color, pro_status_pledge)
            VALUES (:pro_type_id, :pro_detail, :pro_day_in, :pro_cost_end, :pro_cost, :pro_quantity, :pro_img_id, :pro_status, :pro_condition, :pro_defect_detail, :pro_brand, :pro_name_brand, :pro_version_mark, :pro_version, :pro_color, :pro_status_pledge)');

        $insert_success = $insert_data->execute([
            'pro_type_id'       => $_POST['pro_type_id'],
            'pro_detail'        => $_POST['pro_detail'],
            'pro_day_in'        => $upload_datetime,
            'pro_cost_end'      => $pro_cost_end,
            'pro_cost'          => $_POST['pro_cost'],
            'pro_quantity'      => $_POST['pro_quantity'],
            'pro_img_id'        => $new_img_name,
            'pro_status'        => $_POST['pro_status'],
            'pro_condition'     => $_POST['pro_condition'],
            'pro_defect_detail' => $_POST['pro_defect_detail'],
            'pro_brand'         => $pro_brand,
            'pro_name_brand'    => $pro_name_brand,
            'pro_version_mark'  => $pro_version_mark,
            'pro_version'       => $pro_version,
            'pro_color'         => $_POST['pro_color'],
            'pro_status_pledge' => $_POST['pro_status_pledge']
        ]);

        if ($insert_success) {
            $pro_id = $db->lastInsertId();
            $res_data = [
                'msg_res' => 'success',
                'pro_id'    => $pro_id
            ];
        } else {
            $res_data = ['msg_res' => 'error'];
        }
    } catch (PDOException $e) {
        $res_data = [
            'msg_res' => 'error',
            'error'   => $e->getMessage()
        ];
    }

    echo json_encode($res_data);
}

if (isset($_POST['add_product_select'])) {
    $res_data = [];

    // รับค่าจากฟอร์ม
    $cus_id  = $_POST['cus_id'];
    $pro_id  = $_POST['pro_id'];
    $ps_type = $_POST['ps_type'];

    if (!$cus_id || !$pro_id || !$ps_type) {
        echo json_encode(['msg_res' => 'missing_data']);
        exit;
    }

    try {
        // STEP 1: ตรวจสอบว่ามีข้อมูลนี้อยู่แล้วหรือยัง
        $check_stmt = $db->prepare("SELECT ps_id FROM tbl_product_select WHERE cus_id = :cus_id AND pro_id = :pro_id AND ps_type = :ps_type");
        $check_stmt->execute([
            'cus_id'  => $cus_id,
            'pro_id'  => $pro_id,
            'ps_type' => $ps_type
        ]);

        if ($check_stmt->rowCount() > 0) {
            // ถ้ามีข้อมูลอยู่แล้ว
            $res_data = ['msg_res' => 'exists'];
        } else {
            // STEP 2: ถ้ายังไม่มี → INSERT ข้อมูลใหม่
            $insert_stmt = $db->prepare("INSERT INTO tbl_product_select (cus_id, pro_id, ps_type) VALUES (:cus_id, :pro_id, :ps_type)");
            $insert_stmt->execute([
                'cus_id'  => $cus_id,
                'pro_id'  => $pro_id,
                'ps_type' => $ps_type
            ]);

            if ($insert_stmt->rowCount() > 0) {
                $res_data = ['msg_res' => 'success'];
            } else {
                $res_data = ['msg_res' => 'insert_fail'];
            }
        }
    } catch (PDOException $e) {
        $res_data = [
            'msg_res' => 'error',
            'error'   => $e->getMessage()
        ];
    }

    echo json_encode($res_data);
}


// if (isset($_POST['add_pledge'])) {
//     $res_data = [];
//     date_default_timezone_set('Asia/Bangkok');

//     $upload_datetime = date('Y-m-d H:i:s');

//     // เพิ่มข้อมูลการจำนำ
//     try {
//         $insert_data = $db->prepare('INSERT INTO tbl_pledge 
//             (pledge_date, cus_id, pledge_total, pledge_deduct, pledge_period, pledge_status)
//             VALUES (:pledge_date, :cus_id, :pledge_total, :pledge_deduct, :pledge_period, :pledge_status)');

//         $insert_success = $insert_data->execute([
//             'pledge_date'    => $_POST['pledge_date'],
//             'cus_id'         => $_POST['cus_id'],
//             'pledge_total'   => $_POST['pledge_total'],
//             'pledge_deduct'  => $_POST['pledge_deduct'],
//             'pledge_period'  => $_POST['pledge_period'],
//             'pledge_status'  => $_POST['pledge_status']
//         ]);

//         if ($insert_success) {
//             $res_data = [
//                 'msg_res' => 'success',
//                 'data'    => ''
//             ];
//         } else {
//             $res_data = ['msg_res' => 'error'];
//         }

//     } catch (PDOException $e) {
//         $res_data = [
//             'msg_res' => 'error',
//             'error'   => $e->getMessage()
//         ];
//     }

//     echo json_encode($res_data);
// }

if (isset($_POST['load_employee'])) {
    $res_data = [];
    $arr_data = [];

    $select_data = $db->prepare('SELECT `emp_id`, `emp_name`, `emp_username`, `emp_password`, `emp_role`, `emp_time_stamp`, `emp_img`
                                    FROM `tbl_employee` ORDER BY `emp_id` DESC');
    if ($select_data->execute()) {
        if ($select_data->rowCount() != 0) {
            while ($row = $select_data->fetch(PDO::FETCH_ASSOC)) {
                $arr_data[] = $row;
            }

            $res_data = [
                'msg_res'       => 'success',
                'data'          => $arr_data
            ];
        } else {
            $res_data = [
                'msg_res'       => 'null',
                'data'          => ''
            ];
        }
    } else {
        $res_data = [
            'msg_res'       => 'error',
            'data'          => ''
        ];
    }

    echo json_encode($res_data);
}

if (isset($_POST['load_customer'])) {
    $res_data = [];
    $arr_data = [];

    $select_data = $db->prepare('SELECT `cus_id`, `cus_fname`, `cus_lname`, `cus_card_id`, `cus_phone`, `cus_image`, `cus_status`, `cus_mark`, `cus_problem`, `cus_time_problem`, `cus_address`, `cus_province`, `cus_district`, `cus_subdistrict`
                                 FROM `tbl_customer` ORDER BY `cus_id` DESC');

    if ($select_data->execute()) {
        if ($select_data->rowCount() != 0) {
            while ($row = $select_data->fetch(PDO::FETCH_ASSOC)) {

                // ✅ แปลงวันที่และเวลา cus_time_problem เป็นเวลาของไทย พร้อมรูปแบบ วัน/เดือน/ปี(พ.ศ.) ชื่อเดือนย่อไทย
                if (!empty($row['cus_time_problem'])) {
                    $datetime = new DateTime($row['cus_time_problem'], new DateTimeZone('UTC'));
                    $datetime->setTimezone(new DateTimeZone('Asia/Bangkok'));

                    // เดือนแบบย่อไทย
                    $thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];

                    $day = $datetime->format('d');
                    $monthIndex = (int)$datetime->format('m') - 1;
                    $monthThai = $thaiMonths[$monthIndex];
                    $year = $datetime->format('Y') + 543;
                    $time = $datetime->format('H:i:s');

                    $row['cus_time_problem'] = "{$day}/{$monthThai}/{$year}/{$time}";
                }

                $arr_data[] = $row;
            }

            $res_data = [
                'msg_res' => 'success',
                'data'    => $arr_data
            ];
        } else {
            $res_data = [
                'msg_res' => 'null',
                'data'    => ''
            ];
        }
    } else {
        $res_data = [
            'msg_res' => 'error',
            'data'    => ''
        ];
    }

    echo json_encode($res_data);
}

if (isset($_POST['load_product'])) {
    $res_data = [];
    $arr_data = [];

    $select_data = $db->prepare('SELECT `pro_id`, `pro_type_id`, `pro_detail`, `pro_day_in`, `pro_cost`, `pro_quantity`, `pro_img_id`, `pro_status`, `pro_condition`, `pro_defect_detail`, `pro_brand`, `pro_name_brand`, `pro_version`, `pro_version_mark`, `pro_color`, `pro_status_pledge`
                                 FROM `tbl_product` ORDER BY `pro_id` DESC');
    if ($select_data->execute()) {
        if ($select_data->rowCount() != 0) {
            while ($row = $select_data->fetch(PDO::FETCH_ASSOC)) {
                $arr_data[] = $row;
            }

            $res_data = [
                'msg_res'       => 'success',
                'data'          => $arr_data
            ];
        } else {
            $res_data = [
                'msg_res'       => 'null',
                'data'          => ''
            ];
        }
    } else {
        $res_data = [
            'msg_res'       => 'error',
            'data'          => ''
        ];
    }

    echo json_encode($res_data);
}

//     if (isset($_POST['add_product'])) {
//     $res_data = [];

//     date_default_timezone_set('Asia/Bangkok');

//     $select_data = $db->prepare('SELECT `pro_id` FROM `tbl_product` ORDER BY ABS(pro_id) DESC');
//     if ($select_data->execute()) {
//         if ($select_data->rowCount() == 0) {
//             $newID = '10000000001';
//         } else {
//             $row = $select_data->fetch(PDO::FETCH_ASSOC);
//             $newID = $row['pro_id'] + 1;
//         }

//         $upload_datetime = date('Y-m-d H:i:s');

//         if ($_FILES['pro_img_id']['name'] != '') {
//             $img_name = $_FILES['pro_img_id']['name'];
//             $img_path = '../img/img_pro/'; // ปรับ path ตามระบบคุณ
//             $arrimage = ['image/jpg', 'image/png', 'image/gif', 'image/jpeg'];

//             if (in_array($_FILES['pro_img_id']['type'], $arrimage)) {
//                 $file_ext = pathinfo($img_name, PATHINFO_EXTENSION);
//                 $base_name = pathinfo($img_name, PATHINFO_FILENAME);
//                 $new_img_name = $img_name;
//                 $counter = 1;
//                 while (file_exists($img_path . $new_img_name)) {
//                     $new_img_name = $base_name . '_' . $counter . '.' . $file_ext;
//                     $counter++;
//                 }

//                 // อัปโหลดไฟล์รูป
//                 if (move_uploaded_file($_FILES['pro_img_id']['tmp_name'], $img_path . $new_img_name)) {
//                     $insert_data = $db->prepare('INSERT INTO `tbl_product`(`pro_id`, `pro_data`, `pro_type_id`, `pro_detail`, `pro_day_in`, `pro_cost_end`, `pro_cost`, `pro_quantity`, `pro_img_id`, `pro_status`)
//                         VALUES (:pro_id, :pro_data, :pro_type_id, :pro_detail, :pro_day_in, :pro_cost_end, :pro_cost, :pro_quantity, :pro_img_id, :pro_status)');

//                     if ($insert_data->execute([
//                         'pro_id' => $newID,
//                         'pro_data' => $_POST['pro_data'],
//                         'pro_type_id' => $_POST['pro_type_id'],
//                         'pro_detail' => $_POST['pro_detail'],
//                         'pro_day_in' => $upload_datetime,
//                         'pro_cost_end' => $_POST['pro_cost_end'],
//                         'pro_cost' => $_POST['pro_cost'],
//                         'pro_quantity' => $_POST['pro_quantity'],
//                         'pro_img_id' => $new_img_name,
//                         'pro_status' => $_POST['pro_status']
//                     ])) {
//                         $res_data = ['msg_res' => 'success', 'data' => ''];
//                     } else {
//                         $res_data = ['msg_res' => 'error', 'data' => ''];
//                     }
//                 } else {
//                     $res_data = ['msg_res' => 'up_fail', 'data' => ''];
//                 }
//             } else {
//                 $res_data = ['msg_res' => 'type_fail', 'data' => ''];
//             }
//         }else{
//             // ถ้าไม่มีการอัปโหลดไฟล์ใหม่ ให้ใช้ชื่อไฟล์เดิม
//                 $new_img_name = $_POST['current_image'];

//                 $insert_data = $db->prepare('INSERT INTO `tbl_product`(`pro_id`, `pro_data`, `pro_type_id`, `pro_detail`, `pro_day_in`, `pro_cost_end`, `pro_cost`, `pro_quantity`, `pro_img_id`, `pro_status`)
//                         VALUES (:pro_id, :pro_data, :pro_type_id, :pro_detail, :pro_day_in, :pro_cost_end, :pro_cost, :pro_quantity, :pro_img_id, :pro_status)');
//                 if ($insert_data->execute([
//                     'pro_id' => $newID,
//                         'pro_data' => $_POST['pro_data'],
//                         'pro_type_id' => $_POST['pro_type_id'],
//                         'pro_detail' => $_POST['pro_detail'],
//                         'pro_day_in' => $upload_datetime,
//                         'pro_cost_end' => $_POST['pro_cost_end'],
//                         'pro_cost' => $_POST['pro_cost'],
//                         'pro_quantity' => $_POST['pro_quantity'],
//                         'pro_img_id' => $new_img_name,
//                         'pro_status' => $_POST['pro_status']
//                 ])) {
//                     $res_data = [
//                         'msg_res' => 'success',
//                         'data' => ''
//                     ];
//                 } else {
//                     $res_data = [
//                         'msg_res' => 'error',
//                         'data' => ''
//                     ];
//                 }
//         }
//     } else {
//         $res_data = ['msg_res' => 'false', 'data' => ''];
//     }

//     echo json_encode($res_data);
// }


//แก้ไขพนักงาน EDIT EMPLOYEE-------------------------------------------------------------------------------------------------->

if (isset($_POST['edit_employee'])) {
    $res_data = [];

    $emp_id = $_POST['emp_id'];
    $emp_name = $_POST['emp_name'];
    $emp_username = $_POST['emp_username'];
    $emp_password = $_POST['emp_password'];
    $emp_role = $_POST['emp_role'];
    $emp_time_stamp = date('Y-m-d H:i:s');
    $emp_img = null;

    $img_path = '../img/img_emp/';
    $arrimage = ['image/jpg', 'image/png', 'image/gif', 'image/jpeg'];

    // ตรวจสอบว่ามีการอัปโหลดไฟล์ใหม่หรือไม่
    if (isset($_FILES['emp_img']) && $_FILES['emp_img']['name'] != '') {
        $img_type = $_FILES['emp_img']['type'];

        if (in_array($img_type, $arrimage)) {
            // ลบไฟล์รูปภาพเดิมถ้ามี
            $select_data = $db->prepare('SELECT `emp_img` FROM `tbl_employee` WHERE `emp_id` = :emp_id');
            $select_data->bindParam(':emp_id', $emp_id, PDO::PARAM_INT);
            $select_data->execute();
            $row = $select_data->fetch(PDO::FETCH_ASSOC);

            if ($row && file_exists($img_path . $row['emp_img'])) {
                unlink($img_path . $row['emp_img']); // ลบรูปเก่า
            }

            // ตั้งชื่อไฟล์ใหม่
            $ext = pathinfo($_FILES['emp_img']['name'], PATHINFO_EXTENSION);
            $new_img_name = 'employee_' . time() . '_' . uniqid() . '.' . $ext;

            if (move_uploaded_file($_FILES['emp_img']['tmp_name'], $img_path . $new_img_name)) {
                $emp_img = $new_img_name;
            } else {
                echo json_encode(['msg_res' => 'up_fail', 'data' => 'อัปโหลดไม่สำเร็จ']);
                exit;
            }
        } else {
            echo json_encode(['msg_res' => 'type_fail', 'data' => 'ประเภทไฟล์ไม่ถูกต้อง']);
            exit;
        }
    }

    // ถ้าไม่มีการอัปโหลดรูปใหม่ ให้ใช้รูปเดิม
    if (!$emp_img) {
        $select_data = $db->prepare('SELECT `emp_img` FROM `tbl_employee` WHERE `emp_id` = :emp_id');
        $select_data->bindParam(':emp_id', $emp_id, PDO::PARAM_INT);
        $select_data->execute();
        $row = $select_data->fetch(PDO::FETCH_ASSOC);
        $emp_img = $row['emp_img'];
    }

    // อัปเดตข้อมูลพนักงาน
    $update_data = $db->prepare('UPDATE `tbl_employee` SET
        `emp_name` = :emp_name,
        `emp_username` = :emp_username,
        `emp_password` = :emp_password,
        `emp_role` = :emp_role,
        `emp_time_stamp` = :emp_time_stamp,
        `emp_img` = :emp_img
        WHERE `emp_id` = :emp_id');

    $update_data->bindParam(':emp_name', $emp_name);
    $update_data->bindParam(':emp_username', $emp_username);
    $update_data->bindParam(':emp_password', $emp_password);
    $update_data->bindParam(':emp_role', $emp_role);
    $update_data->bindParam(':emp_time_stamp', $emp_time_stamp);
    $update_data->bindParam(':emp_img', $emp_img);
    $update_data->bindParam(':emp_id', $emp_id, PDO::PARAM_INT);

    if ($update_data->execute()) {
        echo json_encode(['msg_res' => 'success']);
    } else {
        echo json_encode(['msg_res' => 'error']);
    }
}


//แก้ไขลูกค้า EDIT CUSTOMER-------------------------------------------------------------------------------------------------->

if (isset($_POST['edit_customer'])) {
    $res_data = [];

    $cus_id = $_POST['cus_id'];
    $cus_fname = $_POST['cus_fname'];
    $cus_lname = $_POST['cus_lname'];
    $cus_card_id = $_POST['cus_card_id'];
    $cus_phone = $_POST['cus_phone'];
    $cus_status = $_POST['cus_status'];
    $cus_image = null;
    $cus_mark = $_POST['cus_mark'];
    $cus_problem = $_POST['cus_problem'];
    $cus_time_problem = $_POST['cus_time_problem'];
    $cus_address = $_POST['cus_address']; // ✅ เดิม
    $cus_province = $_POST['cus_province']; // ✅ ใหม่
    $cus_district = $_POST['cus_district']; // ✅ ใหม่
    $cus_subdistrict = $_POST['cus_subdistrict']; // ✅ ใหม่

    $img_path = '../img/img_cus/';
    $arrimage = ['image/jpg', 'image/png', 'image/gif', 'image/jpeg'];

    // ตรวจสอบว่ามีการอัปโหลดไฟล์ใหม่หรือไม่
    if (isset($_FILES['cus_image']) && $_FILES['cus_image']['name'] != '') {
        $img_type = $_FILES['cus_image']['type'];

        if (in_array($img_type, $arrimage)) {
            // ลบรูปภาพเดิม (ถ้ามี)
            $select_data = $db->prepare('SELECT `cus_image` FROM `tbl_customer` WHERE `cus_id` = :cus_id');
            $select_data->bindParam(':cus_id', $cus_id, PDO::PARAM_INT);
            $select_data->execute();
            $row = $select_data->fetch(PDO::FETCH_ASSOC);

            if ($row && file_exists($img_path . $row['cus_image'])) {
                unlink($img_path . $row['cus_image']);
            }

            // สร้างชื่อใหม่ให้รูป
            $ext = pathinfo($_FILES['cus_image']['name'], PATHINFO_EXTENSION);
            $new_img_name = 'customer_' . time() . '_' . uniqid() . '.' . $ext;

            if (move_uploaded_file($_FILES['cus_image']['tmp_name'], $img_path . $new_img_name)) {
                $cus_image = $new_img_name;
            } else {
                echo json_encode(['msg_res' => 'up_fail', 'data' => 'อัปโหลดไม่สำเร็จ']);
                exit;
            }
        } else {
            echo json_encode(['msg_res' => 'type_fail', 'data' => 'ประเภทไฟล์ไม่ถูกต้อง']);
            exit;
        }
    }

    // ถ้าไม่มีการอัปโหลดรูปใหม่ ใช้รูปเดิม
    if (!$cus_image) {
        $select_data = $db->prepare('SELECT `cus_image` FROM `tbl_customer` WHERE `cus_id` = :cus_id');
        $select_data->bindParam(':cus_id', $cus_id, PDO::PARAM_INT);
        $select_data->execute();
        $row = $select_data->fetch(PDO::FETCH_ASSOC);
        $cus_image = $row['cus_image'];
    }

    // ✅ เพิ่ม cus_province, cus_district, cus_subdistrict เข้า SQL
    $update_data = $db->prepare('UPDATE `tbl_customer` SET
        `cus_fname` = :cus_fname,
        `cus_lname` = :cus_lname,
        `cus_card_id` = :cus_card_id,
        `cus_phone` = :cus_phone,
        `cus_image` = :cus_image,
        `cus_status` = :cus_status,
        `cus_mark` = :cus_mark,
        `cus_problem` = :cus_problem,
        `cus_time_problem` = :cus_time_problem,
        `cus_address` = :cus_address,
        `cus_province` = :cus_province,
        `cus_district` = :cus_district,
        `cus_subdistrict` = :cus_subdistrict
        WHERE `cus_id` = :cus_id');

    $update_data->bindParam(':cus_fname', $cus_fname);
    $update_data->bindParam(':cus_lname', $cus_lname);
    $update_data->bindParam(':cus_card_id', $cus_card_id);
    $update_data->bindParam(':cus_phone', $cus_phone);
    $update_data->bindParam(':cus_image', $cus_image);
    $update_data->bindParam(':cus_status', $cus_status);
    $update_data->bindParam(':cus_mark', $cus_mark);
    $update_data->bindParam(':cus_problem', $cus_problem);
    $update_data->bindParam(':cus_time_problem', $cus_time_problem);
    $update_data->bindParam(':cus_address', $cus_address);
    $update_data->bindParam(':cus_province', $cus_province);
    $update_data->bindParam(':cus_district', $cus_district);
    $update_data->bindParam(':cus_subdistrict', $cus_subdistrict);
    $update_data->bindParam(':cus_id', $cus_id, PDO::PARAM_INT);

    if ($update_data->execute()) {
        echo json_encode(['msg_res' => 'success']);
    } else {
        echo json_encode(['msg_res' => 'error']);
    }
}

//แก้ไขสินค้า EDIT PRODUCT-------------------------------------------------------------------------------------------------->

// if (isset($_POST['edit_product'])) {
//     $res_data = [];

//     $pro_id = $_POST['pro_id'];

//     $select_old = $db->prepare("SELECT * FROM `tbl_product` WHERE pro_id = :pro_id");
//     $select_old->execute([':pro_id' => $pro_id]);
//     $old = $select_old->fetch(PDO::FETCH_ASSOC);

//     if (!$old) {
//         echo json_encode(['msg_res' => 'not_found']);
//         exit;
//     }

//     // ❌ ลบ $pro_data ออก ไม่ใช้งานอีกต่อไป
//     $pro_type_id   = $_POST['pro_type_id']   ?? $old['pro_type_id'];
//     $pro_detail    = $_POST['pro_detail']    ?? $old['pro_detail'];
//     $pro_cost      = $_POST['pro_cost']      ?? $old['pro_cost'];
//     $pro_quantity  = $_POST['pro_quantity']  ?? $old['pro_quantity'];
//     $pro_status    = $_POST['pro_status']    ?? $old['pro_status'];
//     $pro_condition = $_POST['pro_condition'] ?? $old['pro_condition'];
//     $pro_brand = $_POST['pro_brand'] ?? $old['pro_brand'];
//     $pro_name_brand = $_POST['pro_name_brand'] ?? $old['pro_name_brand'];
//     $pro_version = $_POST['pro_version'] ?? $old['pro_version'];
//     $pro_version_mark = $_POST['pro_version_mark'] ?? $old['pro_version_mark'];
//     $pro_color = $_POST['pro_color'] ?? $old['pro_color'];

//     $pro_day_in = $old['pro_day_in'];

//     if ($pro_status != $old['pro_status']) {
//         $pro_cost_end = date("Y-m-d H:i:s");
//     } else {
//         $pro_cost_end = $old['pro_cost_end'];
//     }

//     $pro_img_id = null;

//     $img_path = '../img/img_pro/';
//     $arrimage = ['image/jpg', 'image/png', 'image/gif', 'image/jpeg'];

//     if (isset($_FILES['pro_img_id']) && $_FILES['pro_img_id']['name'] != '') {
//         $img_type = $_FILES['pro_img_id']['type'];

//         if (in_array($img_type, $arrimage)) {
//             $select_data = $db->prepare('SELECT `pro_img_id` FROM `tbl_product` WHERE `pro_id` = :pro_id');
//             $select_data->bindParam(':pro_id', $pro_id, PDO::PARAM_INT);
//             $select_data->execute();
//             $row = $select_data->fetch(PDO::FETCH_ASSOC);

//             if ($row && file_exists($img_path . $row['pro_img_id'])) {
//                 unlink($img_path . $row['pro_img_id']);
//             }

//             $ext = pathinfo($_FILES['pro_img_id']['name'], PATHINFO_EXTENSION);
//             $new_img_name = 'product_' . time() . '_' . uniqid() . '.' . $ext;

//             if (move_uploaded_file($_FILES['pro_img_id']['tmp_name'], $img_path . $new_img_name)) {
//                 $pro_img_id = $new_img_name;
//             } else {
//                 echo json_encode(['msg_res' => 'up_fail', 'data' => 'อัปโหลดไม่สำเร็จ']);
//                 exit;
//             }
//         } else {
//             echo json_encode(['msg_res' => 'type_fail', 'data' => 'ประเภทไฟล์ไม่ถูกต้อง']);
//             exit;
//         }
//     }

//     if (!$pro_img_id) {
//         $select_data = $db->prepare('SELECT `pro_img_id` FROM `tbl_product` WHERE `pro_id` = :pro_id');
//         $select_data->bindParam(':pro_id', $pro_id, PDO::PARAM_INT);
//         $select_data->execute();
//         $row = $select_data->fetch(PDO::FETCH_ASSOC);
//         $pro_img_id = $row['pro_img_id'];
//     }

//     $update_data = $db->prepare('UPDATE `tbl_product` SET
//         `pro_type_id` = :pro_type_id,
//         `pro_detail` = :pro_detail,
//         `pro_day_in` = :pro_day_in,
//         `pro_cost_end` = :pro_cost_end,
//         `pro_cost` = :pro_cost,
//         `pro_quantity` = :pro_quantity,
//         `pro_img_id` = :pro_img_id,
//         `pro_status` = :pro_status,
//         `pro_condition` = :pro_condition,
//         `pro_brand` = :pro_brand,
//         `pro_name_brand` = :pro_name_brand,
//         `pro_version` = :pro_version,
//         `pro_version_mark` = :pro_version_mark,
//         `pro_color` = :pro_color
//         WHERE `pro_id` = :pro_id');

//     $update_data->bindParam(':pro_type_id', $pro_type_id);
//     $update_data->bindParam(':pro_detail', $pro_detail);
//     $update_data->bindParam(':pro_day_in', $pro_day_in);
//     $update_data->bindParam(':pro_cost_end', $pro_cost_end);
//     $update_data->bindParam(':pro_cost', $pro_cost);
//     $update_data->bindParam(':pro_quantity', $pro_quantity);
//     $update_data->bindParam(':pro_img_id', $pro_img_id);
//     $update_data->bindParam(':pro_status', $pro_status);
//     $update_data->bindParam(':pro_id', $pro_id, PDO::PARAM_INT);
//     $update_data->bindParam(':pro_condition', $pro_condition);
//     $update_data->bindParam(':pro_brand', $pro_brand);
//     $update_data->bindParam(':pro_name_brand', $pro_name_brand);
//     $update_data->bindParam(':pro_version', $pro_version);
//     $update_data->bindParam(':pro_version_mark', $pro_version_mark);
//     $update_data->bindParam(':pro_color', $pro_color);

//     if ($update_data->execute()) {
//         echo json_encode(['msg_res' => 'success']);
//     } else {
//         echo json_encode(['msg_res' => 'error']);
//     }
// }

if (isset($_POST['edit_product'])) {
    $res_data = [];

    $pro_id = $_POST['pro_id'];

    // ดึงข้อมูลเก่า
    $select_old = $db->prepare("SELECT * FROM `tbl_product` WHERE pro_id = :pro_id");
    $select_old->execute([':pro_id' => $pro_id]);
    $old = $select_old->fetch(PDO::FETCH_ASSOC);

    if (!$old) {
        echo json_encode(['msg_res' => 'not_found']);
        exit;
    }

    $pro_type_id       = $_POST['pro_type_id']       ?? $old['pro_type_id'];
    $pro_detail        = $_POST['pro_detail']        ?? $old['pro_detail'];
    $pro_cost          = $_POST['pro_cost']          ?? $old['pro_cost'];
    $pro_quantity      = $_POST['pro_quantity']      ?? $old['pro_quantity'];
    $pro_status        = $_POST['pro_status']        ?? $old['pro_status'];
    $pro_condition     = $_POST['pro_condition']     ?? $old['pro_condition'];
    $pro_defect_detail = $_POST['pro_defect_detail'] ?? $old['pro_defect_detail'];
    $pro_brand         = $_POST['pro_brand']         ?? $old['pro_brand'];
    $pro_name_brand    = $_POST['pro_name_brand']    ?? $old['pro_name_brand'];
    $pro_version       = $_POST['pro_version']       ?? $old['pro_version'];
    $pro_version_mark  = $_POST['pro_version_mark']  ?? $old['pro_version_mark'];
    $pro_color         = $_POST['pro_color']         ?? $old['pro_color'];
    $pro_status_pledge = $_POST['pro_status_pledge'] ?? $old['pro_status_pledge'];
    $pro_day_in        = $old['pro_day_in'];

    // ✅ ปรับให้มี default ป้องกัน error ถ้าไม่มีค่า
    $old_status   = $old['pro_status'] ?? 0;
    $old_cost_end = $old['pro_cost_end'] ?? null;

    $pro_cost_end = ($pro_status != $old_status) ? date("Y-m-d H:i:s") : $old_cost_end;

    // รูปภาพ
    $pro_img_id = null;
    $img_path = '../img/img_pro/';
    $arrimage = ['image/jpg', 'image/png', 'image/gif', 'image/jpeg'];

    if (isset($_FILES['pro_img_id']) && $_FILES['pro_img_id']['name'] != '') {
        $img_type = $_FILES['pro_img_id']['type'];

        if (in_array($img_type, $arrimage)) {
            $select_data = $db->prepare('SELECT `pro_img_id` FROM `tbl_product` WHERE `pro_id` = :pro_id');
            $select_data->bindParam(':pro_id', $pro_id, PDO::PARAM_INT);
            $select_data->execute();
            $row = $select_data->fetch(PDO::FETCH_ASSOC);

            if ($row && file_exists($img_path . $row['pro_img_id'])) {
                unlink($img_path . $row['pro_img_id']);
            }

            $ext = pathinfo($_FILES['pro_img_id']['name'], PATHINFO_EXTENSION);
            $new_img_name = 'product_' . time() . '_' . uniqid() . '.' . $ext;

            if (move_uploaded_file($_FILES['pro_img_id']['tmp_name'], $img_path . $new_img_name)) {
                $pro_img_id = $new_img_name;
            } else {
                echo json_encode(['msg_res' => 'up_fail', 'data' => 'อัปโหลดไม่สำเร็จ']);
                exit;
            }
        } else {
            echo json_encode(['msg_res' => 'type_fail', 'data' => 'ประเภทไฟล์ไม่ถูกต้อง']);
            exit;
        }
    }

    // ✅ ใช้ข้อมูลรูปจากตัวแปร $old แทนการ query ซ้ำ
    if (!$pro_img_id) {
        $pro_img_id = $old['pro_img_id'];
    }

    // ✅ เพิ่ม try/catch เพื่อกัน error 500
    try {
        // อัปเดตข้อมูลสินค้า
        $update_data = $db->prepare('UPDATE `tbl_product` SET
            `pro_type_id` = :pro_type_id,
            `pro_detail` = :pro_detail,
            `pro_day_in` = :pro_day_in,
            `pro_cost_end` = :pro_cost_end,
            `pro_cost` = :pro_cost,
            `pro_quantity` = :pro_quantity,
            `pro_img_id` = :pro_img_id,
            `pro_status` = :pro_status,
            `pro_condition` = :pro_condition,
            `pro_defect_detail` = :pro_defect_detail,
            `pro_brand` = :pro_brand,
            `pro_name_brand` = :pro_name_brand,
            `pro_version` = :pro_version,
            `pro_version_mark` = :pro_version_mark,
            `pro_color` = :pro_color,
            `pro_status_pledge` = :pro_status_pledge
            WHERE `pro_id` = :pro_id');

        $update_data->bindParam(':pro_type_id', $pro_type_id);
        $update_data->bindParam(':pro_detail', $pro_detail);
        $update_data->bindParam(':pro_day_in', $pro_day_in);
        $update_data->bindParam(':pro_cost_end', $pro_cost_end);
        $update_data->bindParam(':pro_cost', $pro_cost);
        $update_data->bindParam(':pro_quantity', $pro_quantity, PDO::PARAM_INT);
        $update_data->bindParam(':pro_img_id', $pro_img_id);
        $update_data->bindParam(':pro_status', $pro_status, PDO::PARAM_INT);
        $update_data->bindParam(':pro_condition', $pro_condition);
        $update_data->bindParam(':pro_defect_detail', $pro_defect_detail); // ✅ แก้ตัวแปรจาก $update_date → $update_data
        $update_data->bindParam(':pro_brand', $pro_brand);
        $update_data->bindParam(':pro_name_brand', $pro_name_brand);
        $update_data->bindParam(':pro_version', $pro_version);
        $update_data->bindParam(':pro_version_mark', $pro_version_mark);
        $update_data->bindParam(':pro_color', $pro_color);
        $update_data->bindParam(':pro_status_pledge', $pro_status_pledge, PDO::PARAM_INT);
        $update_data->bindParam(':pro_id', $pro_id, PDO::PARAM_INT);

        if ($update_data->execute()) {
            // ✅ เงื่อนไข pro_status/pro_status_pledge สำหรับ checkTodayAllWeek
            if ($pro_status == 3 && $pro_status_pledge == 1) {
                checkTodayAllWeek($db, [
                    'pro_cost' => $pro_cost,
                    'pro_status' => $pro_status,
                    'pro_status_pledge' => $pro_status_pledge
                ], date('Y-m-d'), 'product');
            }

            // ✅ เงื่อนไขเดิม pro_status=3 และ pro_status_pledge=102
            if ($pro_status == 3 && $pro_status_pledge == 102) {
                checkTodayAllWeek($db, [
                    'pro_cost' => $pro_cost,
                    'pro_status' => $pro_status,
                    'pro_status_pledge' => $pro_status_pledge
                ], date('Y-m-d'), 'product');
            }

            echo json_encode(['msg_res' => 'success']);
        } else {
            echo json_encode(['msg_res' => 'error']);
        }
    } catch (PDOException $e) {
        echo json_encode(['msg_res' => 'error', 'error' => $e->getMessage()]);
    }
}



if (isset($_POST['delete_employee'])) {
    $emp_id = $_POST['emp_id'];

    try {
        // ดึงชื่อไฟล์รูปภาพของพนักงาน
        $stmt = $db->prepare('SELECT `emp_img` FROM `tbl_employee` WHERE `emp_id` = :emp_id');
        $stmt->bindParam(':emp_id', $emp_id, PDO::PARAM_INT);
        $stmt->execute();

        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        $image_path = '../img/img_emp/' . $employee['emp_img'];

        // ลบไฟล์รูปภาพถ้ามี
        if (file_exists($image_path) && !empty($employee['emp_img'])) {
            unlink($image_path);  // ลบไฟล์
        }

        // ลบข้อมูลจากฐานข้อมูล
        $stmt = $db->prepare('DELETE FROM `tbl_employee` WHERE `emp_id` = :emp_id');
        $stmt->bindParam(':emp_id', $emp_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(['msg_res' => 'success']);
        } else {
            echo json_encode(['msg_res' => 'error']);
        }
    } catch (Exception $e) {
        echo json_encode(['msg_res' => 'error', 'error' => $e->getMessage()]);
    }
}

if (isset($_POST['delete_pledge'])) {

    $pledge_id = (int)$_POST['pledge_id'];

    try {
        $db->beginTransaction();

        // 1. ดึงข้อมูลใบจำนำ (ใช้คอลัมน์ที่มีจริง)
        $stmt = $db->prepare("
            SELECT pledge_date, pledge_cost_start
            FROM tbl_pledge
            WHERE pledge_id = :pledge_id
        ");
        $stmt->execute([':pledge_id' => $pledge_id]);
        $pledge = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$pledge) {
            throw new Exception('ไม่พบใบจำนำ');
        }

        // 2. หักยอดออกจาก summary รายวัน
        $stmt = $db->prepare("
            UPDATE tbl_summary_daily
            SET 
                total_pledge = total_pledge - :amount,
                total_expense = total_expense - :amount,
                last_update = NOW()
            WHERE sum_date = :sum_date
        ");
        $stmt->execute([
            ':amount'   => $pledge['pledge_cost_start'],
            ':sum_date' => $pledge['pledge_date']
        ]);

        // 3. ลบข้อมูลดอกเบี้ย (ลูก → แม่)
        $stmt = $db->prepare("
            DELETE FROM tbl_interest_round
            WHERE inm_id IN (
                SELECT inm_id 
                FROM tbl_interest_money 
                WHERE pledge_id = :pledge_id
            )
        ");
        $stmt->execute([':pledge_id' => $pledge_id]);

        $stmt = $db->prepare("
            DELETE FROM tbl_interest_money 
            WHERE pledge_id = :pledge_id
        ");
        $stmt->execute([':pledge_id' => $pledge_id]);

        // 4. ลบรายละเอียดใบจำนำ
        $stmt = $db->prepare("
            DELETE FROM tbl_pledge_detail 
            WHERE pledge_id = :pledge_id
        ");
        $stmt->execute([':pledge_id' => $pledge_id]);

        // 5. ลบใบจำนำหลัก
        $stmt = $db->prepare("
            DELETE FROM tbl_pledge 
            WHERE pledge_id = :pledge_id
        ");
        $stmt->execute([':pledge_id' => $pledge_id]);

        $db->commit();

        echo json_encode(['msg_res' => 'success']);
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode([
            'msg_res' => 'error',
            'error'   => $e->getMessage()
        ]);
    }
}




if (isset($_POST['delete_customer'])) {
    $cus_id = $_POST['cus_id'];

    try {
        // เริ่ม transaction
        $db->beginTransaction();

        // STEP 1: ดึง pledge_id ทั้งหมดของลูกค้า
        $stmt = $db->prepare('SELECT pledge_id FROM tbl_pledge WHERE cus_id = :cus_id');
        $stmt->bindParam(':cus_id', $cus_id, PDO::PARAM_INT);
        $stmt->execute();
        $pledge_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

        if (!empty($pledge_ids)) {
            // สร้าง placeholder สำหรับ IN (...)
            $placeholders = implode(',', array_fill(0, count($pledge_ids), '?'));

            // STEP 2: ลบข้อมูลใน tbl_pledge_detail ที่เกี่ยวข้องกับ pledge_id
            $stmt = $db->prepare("DELETE FROM tbl_pledge_detail WHERE pledge_id IN ($placeholders)");
            $stmt->execute($pledge_ids);

            // STEP 3: ลบข้อมูลใน tbl_pledge_interest ที่เกี่ยวข้องกับ pledge_id
            $stmt = $db->prepare("DELETE FROM tbl_pledge_interest WHERE pledge_id IN ($placeholders)");
            $stmt->execute($pledge_ids);

            // STEP 4: ลบข้อมูลใน tbl_pledge ที่เกี่ยวข้องกับ cus_id
            $stmt = $db->prepare("DELETE FROM tbl_pledge WHERE cus_id = ?");
            $stmt->execute([$cus_id]);
        }

        // STEP 5: ดึงชื่อไฟล์รูปภาพลูกค้า
        $stmt = $db->prepare('SELECT cus_image FROM tbl_customer WHERE cus_id = :cus_id');
        $stmt->bindParam(':cus_id', $cus_id, PDO::PARAM_INT);
        $stmt->execute();
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        // STEP 6: ลบไฟล์รูปภาพถ้ามี
        $image_path = '../img/img_cus/' . $customer['cus_image'];
        if (file_exists($image_path) && !empty($customer['cus_image'])) {
            unlink($image_path);
        }

        // STEP 7: ลบข้อมูลลูกค้า
        $stmt = $db->prepare('DELETE FROM tbl_customer WHERE cus_id = :cus_id');
        $stmt->bindParam(':cus_id', $cus_id, PDO::PARAM_INT);
        $stmt->execute();

        // Commit transaction
        $db->commit();

        echo json_encode(['msg_res' => 'success']);
    } catch (Exception $e) {
        // Rollback ถ้ามี error
        $db->rollBack();
        echo json_encode(['msg_res' => 'error', 'error' => $e->getMessage()]);
    }
}



if (isset($_POST['delete_product'])) {
    $pro_id = $_POST['pro_id'];

    try {
        // ดึงชื่อไฟล์รูปภาพของสินค้า
        $stmt = $db->prepare('SELECT `pro_img_id` FROM `tbl_product` WHERE `pro_id` = :pro_id');
        $stmt->bindParam(':pro_id', $pro_id, PDO::PARAM_INT);
        $stmt->execute();

        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        $image_path = '../img/img_pro/' . $product['pro_img_id'];

        // ลบไฟล์รูปภาพถ้ามี
        if (file_exists($image_path)) {
            unlink($image_path);  // ลบไฟล์
        }

        // ลบข้อมูลจากฐานข้อมูล
        $stmt = $db->prepare('DELETE FROM `tbl_product` WHERE `pro_id` = :pro_id');
        $stmt->bindParam(':pro_id', $pro_id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(['msg_res' => 'success']);
        } else {
            echo json_encode(['msg_res' => 'error']);
        }
    } catch (Exception $e) {
        echo json_encode(['msg_res' => 'error', 'error' => $e->getMessage()]);
    }
}

// เช็คข้อมูลลูกค้า
if (isset($_POST['check_customer']) && isset($_POST['cus_id'])) {
    $cus_id = intval($_POST['cus_id']);

    try {
        $stmt = $db->prepare("SELECT cus_id, cus_fname, cus_lname, cus_card_id, cus_phone FROM tbl_customer WHERE cus_id = :cus_id");
        $stmt->bindParam(':cus_id', $cus_id, PDO::PARAM_INT);
        $stmt->execute();

        $customer = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($customer) {
            echo json_encode(['status' => 'found', 'data' => $customer]);
        } else {
            echo json_encode(['status' => 'not_found']);
        }
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'error' => $e->getMessage()]);
    }
    exit;
}

// เช็คข้อมูลสินค้า
if (isset($_POST['check_product']) && isset($_POST['pro_id'])) {
    $pro_id = intval($_POST['pro_id']);

    try {
        $stmt = $db->prepare("SELECT pro_id, pro_type_id, pro_detail, pro_cost FROM tbl_product WHERE pro_id = :pro_id");
        $stmt->bindParam(':pro_id', $pro_id, PDO::PARAM_INT);
        $stmt->execute();

        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($product) {
            echo json_encode(['status' => 'found', 'data' => $product]);
        } else {
            echo json_encode(['status' => 'not_found']);
        }
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'error' => $e->getMessage()]);
    }
    exit;
}

// if (isset($_POST['add_pledge'])) {

//     // รับค่าจาก POST
//     $cus_id          = $_POST['cus_id'] ?? null;
//     $pledge_date_raw = $_POST['pledge_date'] ?? null;
//     $pledge_total    = $_POST['pledge_total'] ?? null;
//     $pledge_deduct   = $_POST['pledge_deduct'] ?? 0;
//     $pledge_period   = $_POST['pledge_period'] ?? null;
//     $pledge_status   = $_POST['pledge_status'] ?? null;
//     $pro_id          = $_POST['pro_id'] ?? null;
//     $pledd_price     = $_POST['pledd_price'] ?? null;
//     $pledd_price_item= $_POST['pledd_price_item'] ?? null;
//     $pledd_status    = $_POST['pledd_status'] ?? null;

//     // แปลงวันที่
//     $pledge_date = null;
//     if (!empty($pledge_date_raw)) {
//         $dt = DateTime::createFromFormat('Y-m-d\TH:i', $pledge_date_raw);
//         $pledge_date = $dt ? $dt->format('Y-m-d H:i:s') : null;
//     }

//     if (
//         !$cus_id || !$pledge_date || !$pledge_total || $pledge_period === null || !$pledge_status ||
//         !$pro_id || !$pledd_price || !$pledd_price_item || !$pledd_status
//     ) {
//         echo json_encode(['status' => 'error', 'error' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
//         exit;
//     }

//     try {
//         // เช็คซ้ำก่อน transaction
//         error_log("== START insert process ==");
//         error_log("Check duplicate for cus_id=$cus_id, date=$pledge_date, total=$pledge_total");

//         $checkStmt = $db->prepare("SELECT pledge_id FROM tbl_pledge WHERE cus_id = :cus_id AND pledge_date = :pledge_date AND pledge_total = :pledge_total");
//         $checkStmt->execute([
//             ':cus_id' => $cus_id,
//             ':pledge_date' => $pledge_date,
//             ':pledge_total' => $pledge_total
//         ]);
//         if ($checkStmt->fetch()) {
//             error_log("DUPLICATE found. Abort.");
//             echo json_encode(['status' => 'error', 'error' => 'ข้อมูลนี้ถูกบันทึกไว้แล้ว']);
//             exit;
//         }

//         // เริ่ม transaction
//         $db->beginTransaction();
//         error_log("BEGIN transaction");

//         // เพิ่มข้อมูล tbl_pledge
//         $stmt1 = $db->prepare("INSERT INTO tbl_pledge
//             (pledge_date, cus_id, pledge_total, pledge_deduct, pledge_period, pledge_status)
//             VALUES (:pledge_date, :cus_id, :pledge_total, :pledge_deduct, :pledge_period, :pledge_status)");
//         $stmt1->execute([
//             ':pledge_date'   => $pledge_date,
//             ':cus_id'        => $cus_id,
//             ':pledge_total'  => $pledge_total,
//             ':pledge_deduct' => $pledge_deduct,
//             ':pledge_period' => $pledge_period,
//             ':pledge_status' => $pledge_status
//         ]);

//         $pledge_id = $db->lastInsertId();
//         error_log("Inserted tbl_pledge id=$pledge_id");

//         // เพิ่มข้อมูล tbl_pledge_detail
//         $stmt2 = $db->prepare("INSERT INTO tbl_pledge_detail
//             (pro_id, pledd_price, pledd_price_item, pledd_status, pledge_id)
//             VALUES (:pro_id, :pledd_price, :pledd_price_item, :pledd_status, :pledge_id)");
//         $stmt2->execute([
//             ':pro_id'           => $pro_id,
//             ':pledd_price'      => $pledd_price,
//             ':pledd_price_item' => $pledd_price_item,
//             ':pledd_status'     => $pledd_status,
//             ':pledge_id'        => $pledge_id
//         ]);
//         error_log("Inserted tbl_pledge_detail for pledge_id=$pledge_id");

//         $db->commit();
//         error_log("COMMIT transaction");

//         echo json_encode(['status' => 'success', 'msg' => 'บันทึกข้อมูลสำเร็จ', 'pledge_id' => $pledge_id]);
//     } catch (Exception $e) {
//         if ($db->inTransaction()) {
//             $db->rollBack();
//             error_log("ROLLBACK due to error");
//         }
//         error_log("ERROR: " . $e->getMessage());
//         echo json_encode(['status' => 'error', 'error' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
//     }

//     exit;
// }

// if (isset($_POST['load_pledge'])) {
//     $res_data = [];
//     $arr_data = [];

//     // ใช้คำสั่ง SQL ที่รวมข้อมูลจาก tbl_pledge, tbl_customer, tbl_pledge_detail, tbl_product
//     $sql = "
//         SELECT 
//             p.pledge_id,
//             p.pledge_date,
//             p.cus_id,
//             p.pledge_total,
//             p.pledge_deduct,
//             p.pledge_period,
//             p.pledge_status,
//             p.pledge_receipt_date,
//             p.pledge_pay_cost,
//             p.pledge_cost_total_all,
//             p.pledge_cost_start,
//             p.pledge_pay_cost_all,

//             c.cus_fname,
//             c.cus_lname,
//             c.cus_card_id,
//             c.cus_phone,
//             c.cus_image,
//             c.cus_status,
//             c.cus_mark,
//             c.cus_problem,
//             c.cus_time_problem,

//             pd.pro_id,
//             pd.pledd_price,
//             pd.pledd_price_item,
//             pd.pledd_status,

//             pr.pro_data,
//             pr.pro_type_id,
//             pr.pro_detail,
//             pr.pro_day_in,
//             pr.pro_cost,
//             pr.pro_quantity,
//             pr.pro_img_id,
//             pr.pro_status,
//             pr.pro_condition,
//             pr.pro_brand,
//             pr.pro_name_brand,
//             pr.pro_version,
//             pr.pro_version_mark

//         FROM tbl_pledge p
//         LEFT JOIN tbl_customer c ON p.cus_id = c.cus_id
//         LEFT JOIN tbl_pledge_detail pd ON p.pledge_id = pd.pledd_id
//         LEFT JOIN tbl_product pr ON pd.pro_id = pr.pro_id
//         ORDER BY p.pledge_id DESC
//     ";

//     $select_data = $db->prepare($sql);

//     if ($select_data->execute()) {
//         if ($select_data->rowCount() != 0) {
//             while ($row = $select_data->fetch(PDO::FETCH_ASSOC)) {
//                 $arr_data[] = $row;
//             }

//             $res_data = [
//                 'msg_res' => 'success',
//                 'data' => $arr_data
//             ];
//         } else {
//             $res_data = [
//                 'msg_res' => 'null',
//                 'data' => ''
//             ];
//         }
//     } else {
//         $res_data = [
//             'msg_res' => 'error',
//             'data' => ''
//         ];
//     }

//     echo json_encode($res_data);
// }

// if (isset($_POST['add_pledge'])) {
//     // รับค่าจาก POST
//     $cus_id           = $_POST['cus_id'] ?? null;
//     $pledge_date_raw  = $_POST['pledge_date'] ?? null;
//     $pledge_total     = $_POST['pledge_total'] ?? null;
//     $pledge_deduct    = $_POST['pledge_deduct'] ?? 0;
//     $pledge_status    = $_POST['pledge_status'] ?? null;
//     $pro_id           = $_POST['pro_id'] ?? null;
//     $pledd_price      = $_POST['pledd_price'] ?? null;
//     $pledd_price_item = $_POST['pledd_price_item'] ?? null;
//     $pledd_status     = $_POST['pledd_status'] ?? null;

//     // แปลงวันที่
//     $pledge_date = null;
//     if (!empty($pledge_date_raw)) {
//         $dt = DateTime::createFromFormat('Y-m-d\TH:i', $pledge_date_raw);
//         $pledge_date = $dt ? $dt->format('Y-m-d H:i:s') : null;
//     }

//     // ตรวจสอบข้อมูลครบถ้วน
//     if (
//         !$cus_id || !$pledge_date || !$pledge_total || !$pledge_status ||
//         !$pro_id || !$pledd_price || !$pledd_price_item || !$pledd_status
//     ) {
//         echo json_encode(['status' => 'error', 'error' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
//         exit;
//     }

//     // คำนวณ pledge_period ตามยอดเงิน
//     $pledge_period = ($pledd_price < 1000) ? 7 : 15;

//     try {
//         // เช็คข้อมูลซ้ำ
//         $checkStmt = $db->prepare("SELECT pledge_id FROM tbl_pledge WHERE cus_id = :cus_id AND pledge_date = :pledge_date AND pledge_total = :pledge_total");
//         $checkStmt->execute([
//             ':cus_id' => $cus_id,
//             ':pledge_date' => $pledge_date,
//             ':pledge_total' => $pledge_total
//         ]);

//         if ($checkStmt->fetch()) {
//             echo json_encode(['status' => 'error', 'error' => 'ข้อมูลนี้ถูกบันทึกไว้แล้ว']);
//             exit;
//         }

//         // เริ่ม transaction
//         $db->beginTransaction();

//         // เพิ่มข้อมูลลงใน tbl_pledge
//         $stmt1 = $db->prepare("INSERT INTO tbl_pledge
//             (pledge_date, cus_id, pledge_total, pledge_deduct, pledge_period, pledge_status, pledge_cost_start)
//             VALUES (:pledge_date, :cus_id, :pledge_total, :pledge_deduct, :pledge_period, :pledge_status, :pledge_cost_start)");
//         $stmt1->execute([
//             ':pledge_date'       => $pledge_date,
//             ':cus_id'            => $cus_id,
//             ':pledge_total'      => $pledge_total,
//             ':pledge_deduct'     => $pledge_deduct,
//             ':pledge_period'     => $pledge_period,
//             ':pledge_status'     => $pledge_status,
//             ':pledge_cost_start' => $pledge_total,  // เก็บ pledge_total ลง pledge_cost_start ด้วย
//         ]);

//         $pledge_id = $db->lastInsertId();

//         // เพิ่มข้อมูลลงใน tbl_pledge_detail
//         $stmt2 = $db->prepare("INSERT INTO tbl_pledge_detail
//             (pro_id, pledd_price, pledd_price_item, pledd_status, pledge_id)
//             VALUES (:pro_id, :pledd_price, :pledd_price_item, :pledd_status, :pledge_id)");
//         $stmt2->execute([
//             ':pro_id'           => $pro_id,
//             ':pledd_price'      => $pledd_price,
//             ':pledd_price_item' => $pledd_price_item,
//             ':pledd_status'     => $pledd_status,
//             ':pledge_id'        => $pledge_id
//         ]);

//         // เพิ่มข้อมูลดอกเบี้ยเริ่มต้นใน tbl_pledge_interest
//         $initial_interest = 50; // กำหนดดอกเบี้ยเริ่มต้นขั้นต่ำ 50 บาท

//         $stmt3 = $db->prepare("INSERT INTO tbl_pledge_interest
//             (pledge_id, interest_start, interest_total, interest_total_all, last_calculated)
//             VALUES (:pledge_id, :interest_start, :interest_total, :interest_total_all, :last_calculated)");
//         $stmt3->execute([
//             ':pledge_id'         => $pledge_id,
//             ':interest_start'    => $initial_interest,
//             ':interest_total'    => $initial_interest,
//             ':interest_total_all' => $initial_interest,
//             ':last_calculated'   => $pledge_date
//         ]);

//         // Commit transaction
//         $db->commit();

//         echo json_encode(['status' => 'success', 'msg' => 'บันทึกข้อมูลสำเร็จ', 'pledge_id' => $pledge_id]);
//     } catch (Exception $e) {
//         if ($db->inTransaction()) $db->rollBack();
//         echo json_encode(['status' => 'error', 'error' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
//     }

//     exit;
// }


// if (isset($_POST['action']) && $_POST['action'] === 'close_pledge') {
//     $pledge_id = $_POST['pledge_id'] ?? null;

//     if (!$pledge_id) {
//         echo json_encode(['status' => 'error', 'error' => 'ไม่พบรหัสรายการจำนำ']);
//         exit;
//     }

//     try {
//         // เปลี่ยนสถานะเป็นปิด (0) เพื่อหยุดการคำนวณดอกเบี้ย
//         $stmt = $db->prepare("UPDATE tbl_pledge SET pledge_status = 0 WHERE pledge_id = :pledge_id");
//         $stmt->execute([':pledge_id' => $pledge_id]);

//         // เปลี่ยนสถานะของดอกเบี้ยให้หยุด
//         $stmt2 = $db->prepare("UPDATE tbl_pledge_interest SET last_calculated = NOW() WHERE pledge_id = :pledge_id");
//         $stmt2->execute([':pledge_id' => $pledge_id]);

//         echo json_encode(['status' => 'success', 'message' => 'ปิดรายการจำนำเรียบร้อย']);
//     } catch (Exception $e) {
//         echo json_encode(['status' => 'error', 'error' => $e->getMessage()]);
//     }

//     exit;
// }



// if (isset($_GET['action']) && $_GET['action'] === 'updateInterest') {
//     function updateInterest($db) {
//         $now = new DateTime();

//         $stmt = $db->query("
//             SELECT p.pledge_id, p.pledge_cost_start, p.pledge_period, i.interest_total, i.last_calculated
//             FROM tbl_pledge p
//             JOIN tbl_pledge_interest i ON p.pledge_id = i.pledge_id
//             WHERE p.pledge_status = 1
//         ");

//         while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
//     //          echo '<pre>';
//     // print_r($diffSeconds);
//     // echo '</pre>';
//             $pledge_id     = $row['pledge_id'];
//             $total         = floatval($row['pledge_cost_start']);
//             $pledge_period = intval($row['pledge_period']); // 7 หรือ 15 วัน
//             $interestNow   = floatval($row['interest_total']);
//             $lastCalc      = new DateTime($row['last_calculated']);

//             // คำนวณเวลาที่ผ่านไปจากเวลาปัจจุบัน (ตอนนี้) และเวลาที่คำนวณล่าสุด
//             $diff = $now->diff($lastCalc);

//             // แปลงระยะเวลาที่ผ่านมาเป็นวินาที
//             $diffSeconds = $diff->days * 24 * 60 * 60 + $diff->h * 60 * 60 + $diff->i * 60 + $diff->s;

//             if ($diffSeconds <= 0) continue;

//             // กำหนดระยะเวลาคำนวณดอกเบี้ยตาม pledge_total
//             if ($total < 1000) {
//                 // ถ้า pledge_total < 1000 คำนวณทุก 7 วัน
//                 $pledge_period = 7; // คำนวณทุก 7 วัน
//             } else {
//                 // ถ้า pledge_total >= 1000 คำนวณทุก 15 วัน
//                 $pledge_period = 15; // คำนวณทุก 15 วัน
//             }

//             // แปลงระยะเวลาจากวันเป็นวินาที
//             $periodSeconds = $pledge_period * 24 * 60 * 60; // 7 วัน หรือ 15 วัน

//             $rate = 0.08; // 8% ต่อรอบ

//             // คำนวณสัดส่วนดอกเบี้ยตามเวลาที่ผ่านไป
//             $interest = $total * $rate * ($diffSeconds / $periodSeconds);

//             // รอบแรก: ถ้า interest ยังเป็น 0 และ < 50 ให้ตั้งเป็น 50
//             if ($interestNow == 0 && $interest < 50) {
//                 $interest = 50;
//             }

//             $newInterestTotal = $interestNow + $interest;

//             // อัปเดตฐานข้อมูล
//             $updateStmt = $db->prepare("
//                 UPDATE tbl_pledge_interest
//                 SET interest_total = :interest_total, last_calculated = :last_calculated
//                 WHERE pledge_id = :pledge_id
//             ");
//             $updateStmt->execute([
//                 ':interest_total'  => $newInterestTotal,
//                 ':last_calculated' => $now->format('Y-m-d H:i:s'),
//                 ':pledge_id'       => $pledge_id
//             ]);
//         }
//     }

//     updateInterest($db);

//     echo json_encode([
//         'status' => 'success',
//         'message' => 'คำนวณดอกเบี้ยเรียบร้อย'
//     ]);
//     exit;
// }

// if (isset($_GET['action']) && $_GET['action'] === 'updateInterest') {
//     function updateInterest($db) {
//         $now = new DateTime();

//         $stmt = $db->query("
//             SELECT p.pledge_id, p.pledge_cost_start, p.pledge_period, i.interest_total, i.interest_total_all, i.last_calculated
//             FROM tbl_pledge p
//             JOIN tbl_pledge_interest i ON p.pledge_id = i.pledge_id
//             WHERE p.pledge_status = 1
//         ");

//         while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
//             $pledge_id     = $row['pledge_id'];
//             $total         = floatval($row['pledge_cost_start']);
//             $pledge_period = intval($row['pledge_period']); // 7 หรือ 15 วัน
//             $interestNow   = floatval($row['interest_total']);
//             $interestAll   = floatval($row['interest_total_all']);
//             $lastCalc      = new DateTime($row['last_calculated']);

//             // คำนวณเวลาที่ผ่านไปจากเวลาปัจจุบัน (ตอนนี้) และเวลาที่คำนวณล่าสุด
//             $diff = $now->diff($lastCalc);

//             // แปลงระยะเวลาที่ผ่านมาเป็นวินาที
//             $diffSeconds = $diff->days * 24 * 60 * 60 + $diff->h * 60 * 60 + $diff->i * 60 + $diff->s;

//             if ($diffSeconds <= 0) continue;

//             // กำหนดระยะเวลาคำนวณดอกเบี้ยตาม pledge_total
//             if ($total < 1000) {
//                 $pledge_period = 7;
//             } else {
//                 $pledge_period = 15;
//             }

//             // แปลงระยะเวลาจากวันเป็นวินาที
//             $periodSeconds = $pledge_period * 24 * 60 * 60;

//             $rate = 0.08;

//             // คำนวณสัดส่วนดอกเบี้ยตามเวลาที่ผ่านไป
//             $interest = $total * $rate * ($diffSeconds / $periodSeconds);

//             if ($interestNow == 0 && $interest < 50) {
//                 $interest = 50;
//             }

//             $newInterestTotal = $interestNow + $interest;
//             $newInterestTotalAll = $interestAll + $interest;

//             // อัปเดตฐานข้อมูล
//             $updateStmt = $db->prepare("
//                 UPDATE tbl_pledge_interest
//                 SET interest_total = :interest_total,
//                     interest_total_all = :interest_total_all,
//                     last_calculated = :last_calculated
//                 WHERE pledge_id = :pledge_id
//             ");
//             $updateStmt->execute([
//                 ':interest_total'      => $newInterestTotal,
//                 ':interest_total_all'  => $newInterestTotalAll,
//                 ':last_calculated'     => $now->format('Y-m-d H:i:s'),
//                 ':pledge_id'           => $pledge_id
//             ]);
//         }
//     }

//     updateInterest($db);

//     echo json_encode([
//         'status' => 'success',
//         'message' => 'คำนวณดอกเบี้ยเรียบร้อย'
//     ]);
//     exit;
// }
// if (isset($_GET['action']) && $_GET['action'] === 'updateInterest') {
//     function updateInterest($db)
//     {
//         $now = new DateTime();

//         $stmt = $db->query("
//             SELECT p.pledge_id, p.pledge_cost_start, p.pledge_period, i.interest_total, i.interest_total_all, i.last_calculated
//             FROM tbl_pledge p
//             JOIN tbl_pledge_interest i ON p.pledge_id = i.pledge_id
//             WHERE p.pledge_status = 1
//         ");

//         while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
//             $pledge_id     = $row['pledge_id'];
//             $total         = floatval($row['pledge_cost_start']);
//             $pledge_period = intval($row['pledge_period']); // 7 หรือ 15 วัน
//             $interestNow   = floatval($row['interest_total']);
//             $interestAll   = floatval($row['interest_total_all']);
//             $lastCalc      = new DateTime($row['last_calculated']);

//             $diff = $now->diff($lastCalc);

//             $diffSeconds = $diff->days * 24 * 60 * 60 + $diff->h * 60 * 60 + $diff->i * 60 + $diff->s;

//             if ($total < 1000) {
//                 $pledge_period = 7;
//             } else {
//                 $pledge_period = 15;
//             }

//             // ใช้รอบปกติ (7 หรือ 15 วัน)
//             $periodSeconds = $pledge_period * 24 * 60 * 60;

//             // ถ้ายังไม่ถึงรอบเวลาคำนวณ ดอกเบี้ยไม่เพิ่ม
//             if ($diffSeconds < $periodSeconds) {
//                 continue;
//             }

//             $rate = 0.08; // 8% ต่อรอบ

//             // คำนวณสัดส่วนดอกเบี้ยตามเวลาที่ผ่านไป
//             $interest = $total * $rate * ($diffSeconds / $periodSeconds);

//             // กรณีรอบแรก: ถ้า interest_total เป็น 0 และดอกเบี้ยยังต่ำกว่า 50 บาท ให้ตั้งเป็น 50
//             if ($interestNow == 0 && $interest < 50) {
//                 $interest = 50;
//             }

//             $newInterestTotal = $interestNow + $interest;
//             $newInterestTotalAll = $interestAll + $interest;

//             $updateStmt = $db->prepare("
//                 UPDATE tbl_pledge_interest
//                 SET interest_total = :interest_total,
//                     interest_total_all = :interest_total_all,
//                     last_calculated = :last_calculated
//                 WHERE pledge_id = :pledge_id
//             ");
//             $updateStmt->execute([
//                 ':interest_total'      => $newInterestTotal,
//                 ':interest_total_all'  => $newInterestTotalAll,
//                 ':last_calculated'     => $now->format('Y-m-d H:i:s'),
//                 ':pledge_id'           => $pledge_id
//             ]);
//         }
//     }

//     updateInterest($db);

//     echo json_encode([
//         'status' => 'success',
//         'message' => 'คำนวณดอกเบี้ยเรียบร้อย'
//     ]);
//     exit;
// }

// if (isset($_POST['edit_pledge'])) {
//     $pledge_id = $_POST['pledge_id'] ?? null;
//     if (!$pledge_id) {
//         echo json_encode(['status' => 'error', 'error' => 'ไม่พบรหัสข้อมูลจำนำ']);
//         exit;
//     }

//     // กำหนด timezone
//     date_default_timezone_set('Asia/Bangkok');
//     $current_datetime = date('Y-m-d H:i:s');

//     try {
//         // ดึงข้อมูลเดิม
//         $oldPledge = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = :pledge_id");
//         $oldPledge->execute([':pledge_id' => $pledge_id]);
//         $oldPledge = $oldPledge->fetch(PDO::FETCH_ASSOC) ?: die(json_encode(['status' => 'error', 'error' => 'ไม่พบข้อมูลจำนำ']));

//         $oldInterest = $db->prepare("SELECT * FROM tbl_pledge_interest WHERE pledge_id = :pledge_id");
//         $oldInterest->execute([':pledge_id' => $pledge_id]);
//         $oldInterest = $oldInterest->fetch(PDO::FETCH_ASSOC) ?: die(json_encode(['status' => 'error', 'error' => 'ไม่พบข้อมูลดอกเบี้ย']));

//         // รับค่าจาก POST หรือใช้ค่าเดิม
//         $interest_total = isset($_POST['interest_total']) ? floatval($_POST['interest_total']) : floatval($oldInterest['interest_total']);
//         $pledge_cost_start = isset($_POST['pledge_cost_start']) ? floatval($_POST['pledge_cost_start']) : floatval($oldPledge['pledge_cost_start']);
//         $pledge_pay_cost = isset($_POST['pledge_pay_cost']) ? floatval($_POST['pledge_pay_cost']) : 0;
//         $pledge_pay_cost_all = floatval($oldPledge['pledge_pay_cost_all']); // ยอดจ่ายสะสมเดิม

//         // คำนวณการหักเงินต้นและดอกเบี้ย ตามยอดที่ลูกหนี้จ่าย
//         $remainingPayment = $pledge_pay_cost;

//         // หักดอกเบี้ยก่อน
//         if ($remainingPayment >= $interest_total) {
//             $remainingPayment -= $interest_total;
//             $interest_total = 0;

//             // หักเงินต้นต่อ
//             if ($remainingPayment >= $pledge_cost_start) {
//                 $remainingPayment -= $pledge_cost_start;
//                 $pledge_cost_start = 0;
//             } else {
//                 $pledge_cost_start -= $remainingPayment;
//                 $remainingPayment = 0;
//             }
//         } else {
//             $interest_total -= $remainingPayment;
//             $remainingPayment = 0;
//         }

//         // รวมยอดค้างชำระทั้งหมด (เงินต้น + ดอกเบี้ย)
//         $pledge_cost_total_all = $interest_total + $pledge_cost_start;

//         // เพิ่มยอดจ่ายสะสม
//         $pledge_pay_cost_all += $pledge_pay_cost;

//         $db->beginTransaction();

//         // อัปเดต tbl_pledge
//         $updatePledge = $db->prepare("
//             UPDATE tbl_pledge SET
//                 pledge_pay_cost = 0,
//                 pledge_pay_cost_all = :pledge_pay_cost_all,
//                 pledge_cost_start = :pledge_cost_start,
//                 pledge_cost_total_all = :total_due,
//                 pledge_receipt_date = CASE WHEN :pledge_cost_start = 0 THEN :current_datetime ELSE pledge_receipt_date END
//             WHERE pledge_id = :pledge_id
//         ");
//         $updatePledge->execute([
//             ':pledge_pay_cost_all' => $pledge_pay_cost_all,
//             ':pledge_cost_start' => $pledge_cost_start,
//             ':total_due' => $pledge_cost_total_all,
//             ':pledge_id' => $pledge_id,
//             ':current_datetime' => $current_datetime
//         ]);

//         // อัปเดต tbl_pledge_interest
//         $updateInterest = $db->prepare("
//             UPDATE tbl_pledge_interest SET
//                 interest_total = :interest_total,
//                 last_calculated = CASE WHEN :pledge_cost_start = 0 THEN :current_datetime ELSE last_calculated END
//             WHERE pledge_id = :pledge_id
//         ");
//         $updateInterest->execute([
//             ':interest_total' => $interest_total,
//             ':pledge_id' => $pledge_id,
//             ':current_datetime' => $current_datetime,
//             ':pledge_cost_start' => $pledge_cost_start
//         ]);

//         // อัปเดต tbl_pledge_detail หากเงินต้นหมดแล้วให้ปิด pledd_status
//         if ($pledge_cost_start <= 0) {
//             $updateDetail = $db->prepare("UPDATE tbl_pledge_detail SET pledd_status = 0 WHERE pledge_id = :pledge_id");
//             $updateDetail->execute([':pledge_id' => $pledge_id]);
//         }

//         $db->commit();

//         echo json_encode(['status' => 'success', 'msg' => 'อัปเดตข้อมูลสำเร็จ']);
//     } catch (Exception $e) {
//         if ($db->inTransaction()) {
//             $db->rollBack();
//         }
//         echo json_encode(['status' => 'error', 'error' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
//     }
//     exit;
// }

if (isset($_POST['pledge_today'])) {
    $res_data = [];
    $arr_data = [];

    // ตั้ง timezone
    date_default_timezone_set('Asia/Bangkok');

    // วันที่วันนี้ (รูปแบบ yyyy-mm-dd)
    $today = date('Y-m-d');

    // ดึงข้อมูลทั้งหมดของวันนี้จากทุกตาราง
    $select_data = $db->prepare("
        SELECT 
            p.*, 
            d.pledd_id, d.pro_id, d.pledd_price, d.pledd_price_item, d.pledd_status,
            i.interest_start, i.interest_total, i.last_calculated, i.interest_total_all
        FROM tbl_pledge p
        LEFT JOIN tbl_pledge_detail d ON p.pledge_id = d.pledge_id
        LEFT JOIN tbl_pledge_interest i ON p.pledge_id = i.pledge_id
        WHERE DATE(p.pledge_date) = :today
        ORDER BY p.pledge_id DESC
    ");

    $select_data->bindParam(':today', $today);

    if ($select_data->execute()) {
        if ($select_data->rowCount() != 0) {
            while ($row = $select_data->fetch(PDO::FETCH_ASSOC)) {
                // แปลงวันที่เป็นไทย
                $datetime = new DateTime($row['pledge_date']);
                $day = $datetime->format('d');
                $month_num = (int)$datetime->format('m');
                $year = $datetime->format('Y') + 543;
                $time = $datetime->format('H:i');

                $thai_months = [
                    1 => 'ม.ค.',
                    2 => 'ก.พ.',
                    3 => 'มี.ค.',
                    4 => 'เม.ย.',
                    5 => 'พ.ค.',
                    6 => 'มิ.ย.',
                    7 => 'ก.ค.',
                    8 => 'ส.ค.',
                    9 => 'ก.ย.',
                    10 => 'ต.ค.',
                    11 => 'พ.ย.',
                    12 => 'ธ.ค.'
                ];
                $thai_month = $thai_months[$month_num];
                $formatted_datetime = "{$day} {$thai_month} {$year} เวลา {$time}";

                $row['pledge_date_thai'] = $formatted_datetime;
                $arr_data[] = $row;
            }

            $res_data = [
                'msg_res' => 'success',
                'data'    => $arr_data
            ];
        } else {
            $res_data = [
                'msg_res' => 'null',
                'data'    => ''
            ];
        }
    } else {
        $res_data = [
            'msg_res' => 'error',
            'data'    => ''
        ];
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($res_data, JSON_UNESCAPED_UNICODE);
}

// if (isset($_POST['add_pledge'])) {
//     $pledge_date           = $_POST['pledge_date'] ?? null;
//     $cus_id                = $_POST['cus_id'] ?? null;
//     $pledge_period         = $_POST['pledge_period'] ?? null; // จำนวนวัน เช่น 7, 15
//     $pledge_status         = $_POST['pledge_status'] ?? null;
//     $pledge_cost_total_all = $_POST['pledge_cost_total_all'] ?? null;
//     $pledge_cost_start     = $_POST['pledge_cost_start'] ?? null;

//     // บังคับให้เป็น null เสมอ
//     $pledge_end_date = null;

//     $pro_id           = $_POST['pro_id'] ?? null;
//     $pledd_price      = $_POST['pledd_price'] ?? null;
//     $pledd_price_item = $_POST['pledd_price_item'] ?? null;
//     $pledd_status     = $_POST['pledd_status'] ?? null;

//     $inm_start_date     = $_POST['inm_start_date'] ?? null; // วันที่เริ่มต้นดอกเบี้ย (เช่นวันที่ปัจจุบัน)
//     $inm_date_pay       = $_POST['inm_date_pay'] ?? null;
//     $inm_status         = $_POST['inm_status'] ?? '-';
//     $inm_quantity_money = $_POST['inm_quantity_money'] ?? 0;
//     $inm_total          = $_POST['inm_total'] ?? 0;
//     $inm_cause          = ($inm_status != '2') ? '-' : ($_POST['inm_cause'] ?? '-');

//     try {
//         $db->beginTransaction();

//         // 1. Insert pledge
//         $stmt1 = $db->prepare("INSERT INTO tbl_pledge (
//             pledge_date, cus_id, pledge_period, pledge_status,
//             pledge_end_date, pledge_cost_total_all, pledge_cost_start
//         ) VALUES (
//             :pledge_date, :cus_id, :pledge_period, :pledge_status,
//             :pledge_end_date, :pledge_cost_total_all, :pledge_cost_start
//         )");
//         $stmt1->execute([
//             ':pledge_date'           => $pledge_date,
//             ':cus_id'                => $cus_id,
//             ':pledge_period'         => $pledge_period,
//             ':pledge_status'         => $pledge_status,
//             ':pledge_end_date'       => $pledge_end_date,
//             ':pledge_cost_total_all' => $pledge_cost_total_all,
//             ':pledge_cost_start'     => $pledge_cost_start
//         ]);
//         $pledge_id = $db->lastInsertId();

//         // 2. Insert pledge_detail ถ้ามี
//         if ($pro_id !== null) {
//             $stmt2 = $db->prepare("INSERT INTO tbl_pledge_detail (
//                 pro_id, pledd_price, pledd_price_item, pledd_status, pledge_id
//             ) VALUES (
//                 :pro_id, :pledd_price, :pledd_price_item, :pledd_status, :pledge_id
//             )");
//             $stmt2->execute([
//                 ':pro_id'           => $pro_id,
//                 ':pledd_price'      => $pledd_price,
//                 ':pledd_price_item' => $pledd_price_item,
//                 ':pledd_status'     => $pledd_status,
//                 ':pledge_id'        => $pledge_id
//             ]);
//         }

//         // 3. Insert interest_money record
//         $stmt3 = $db->prepare("INSERT INTO tbl_interest_money (
//             pledge_id, inm_status, inm_cause, inm_quantity_money, inm_total
//         ) VALUES (
//             :pledge_id, :inm_status, :inm_cause, :inm_quantity_money, :inm_total
//         )");
//         $stmt3->execute([
//             ':pledge_id'          => $pledge_id,
//             ':inm_status'         => $inm_status,
//             ':inm_cause'          => $inm_cause,
//             ':inm_quantity_money' => $inm_quantity_money,
//             ':inm_total'          => $inm_total
//         ]);
//         $inm_id = $db->lastInsertId();

//         // 4. สร้าง tbl_interest_round 10 รอบ ตาม pledge_period
//         //    inm_start_date = จาก $_POST
//         //    inm_end_date = inm_start_date + pledge_period วัน
//         $current_start_date = new DateTime($inm_start_date);
//         $interval_days = (int)$pledge_period;

//         $stmt4 = $db->prepare("INSERT INTO tbl_interest_round (
//             inm_id, inm_round, inm_start_date, inm_end_date
//         ) VALUES (
//             :inm_id, :inm_round, :inm_start_date, :inm_end_date
//         )");

//         for ($round = 1; $round <= 10; $round++) {
//             $start_date_str = $current_start_date->format('Y-m-d');
//             $end_date = clone $current_start_date;
//             $end_date->modify("+$interval_days days");
//             $end_date_str = $end_date->format('Y-m-d');

//             $stmt4->execute([
//                 ':inm_id'        => $inm_id,
//                 ':inm_round'     => $round,
//                 ':inm_start_date'=> $start_date_str,
//                 ':inm_end_date'  => $end_date_str
//             ]);

//             // เริ่มรอบถัดไปที่ end_date ของรอบนี้
//             $current_start_date = $end_date;
//         }

//         $db->commit();

//         echo json_encode([
//             'status' => 'success',
//             'msg' => 'บันทึกข้อมูลสำเร็จ',
//             'pledge_id' => $pledge_id
//         ]);
//     } catch (Exception $e) {
//         if ($db->inTransaction()) $db->rollBack();
//         echo json_encode([
//             'status' => 'error',
//             'error' => $e->getMessage()
//         ]);
//     }
// }


// if (isset($_POST['load_pledge'])) {
//     try {
//         $sql = "
//             SELECT
//                 p.pledge_id,
//                 p.pledge_date,
//                 p.cus_id,
//                 p.pledge_period,
//                 p.pledge_status,
//                 p.pledge_end_date,
//                 p.pledge_cost_total_all,
//                 p.pledge_cost_start,

//                 pd.pledd_id,
//                 pd.pro_id AS detail_pro_id,
//                 pd.pledd_price,
//                 pd.pledd_price_item,
//                 pd.pledd_status,

//                 im.inm_id,
//                 im.inm_round,
//                 im.inm_start_date,
//                 im.inm_end_date,
//                 im.inm_date_pay,
//                 im.inm_status AS inm_status,
//                 im.inm_cause,
//                 im.inm_quantity_money,
//                 im.inm_total,

//                 c.cus_fname,
//                 c.cus_lname,
//                 c.cus_card_id,
//                 c.cus_phone,
//                 c.cus_image,
//                 c.cus_status AS customer_status,
//                 c.cus_mark,
//                 c.cus_problem,
//                 c.cus_time_problem,

//                 pr.pro_data,
//                 pr.pro_type_id,
//                 pr.pro_detail,
//                 pr.pro_day_in,
//                 pr.pro_cost,
//                 pr.pro_quantity,
//                 pr.pro_img_id,
//                 pr.pro_status AS product_status,
//                 pr.pro_condition,
//                 pr.pro_brand,
//                 pr.pro_name_brand,
//                 pr.pro_version,
//                 pr.pro_version_mark,
//                 pr.pro_cost_end
//             FROM tbl_pledge p
//             LEFT JOIN tbl_pledge_detail pd ON pd.pledge_id = p.pledge_id
//             LEFT JOIN tbl_interest_money im ON im.pledge_id = p.pledge_id
//             LEFT JOIN tbl_customer c ON c.cus_id = p.cus_id
//             LEFT JOIN tbl_product pr ON pr.pro_id = pd.pro_id
//             ORDER BY p.pledge_id DESC
//         ";

//         $stmt = $db->prepare($sql);
//         $stmt->execute();

//         $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

//         echo json_encode([
//             'status' => 'success',
//             'data' => $rows
//         ]);
//     } catch (Exception $e) {
//         http_response_code(500);
//         echo json_encode([
//             'status' => 'error',
//             'error' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
//         ]);
//     }

//     exit;
// }

// if (isset($_POST['load_pledge'])) {
//     try {
//         $sql = "
//             SELECT
//                 p.pledge_id,
//                 p.pledge_date,
//                 p.cus_id,
//                 p.pledge_period,
//                 p.pledge_status,
//                 p.pledge_end_date,
//                 p.pledge_cost_total_all,
//                 p.pledge_cost_start,

//                 pd.pledd_id,
//                 pd.pro_id,

//                 c.cus_fname,
//                 c.cus_lname,
//                 c.cus_card_id,
//                 c.cus_phone,
//                 c.cus_image,
//                 c.cus_status,
//                 c.cus_mark,
//                 c.cus_problem,
//                 c.cus_time_problem,

//                 pr.pro_data,
//                 pr.pro_type_id,
//                 pr.pro_detail,
//                 pr.pro_day_in,
//                 pr.pro_cost,
//                 pr.pro_quantity,
//                 pr.pro_img_id,
//                 pr.pro_status,
//                 pr.pro_condition,
//                 pr.pro_brand,
//                 pr.pro_name_brand,
//                 pr.pro_version,
//                 pr.pro_version_mark,
//                 pr.pro_cost_end
//             FROM tbl_pledge p
//             LEFT JOIN tbl_pledge_detail pd ON pd.pledge_id = p.pledge_id
//             LEFT JOIN tbl_customer c ON c.cus_id = p.cus_id
//             LEFT JOIN tbl_product pr ON pr.pro_id = pd.pro_id
//             ORDER BY p.pledge_id DESC
//         ";

//         $stmt = $db->prepare($sql);
//         $stmt->execute();

//         $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

//         echo json_encode([
//             'status' => 'success',
//             'data' => $rows
//         ]);
//     } catch (Exception $e) {
//         http_response_code(500);
//         echo json_encode([
//             'status' => 'error',
//             'error' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
//         ]);
//     }

//     exit;
// }

if (isset($_POST['load_pledge'])) {
    try {
        $sql = "
            SELECT
                p.pledge_id,
                p.pledge_date,
                p.pledge_cost_start,
                p.pledge_cost_total_all,
                c.cus_fname,
                c.cus_lname,
                GROUP_CONCAT(pr.pro_type SEPARATOR ', ') AS product_names
            FROM tbl_pledge p
            LEFT JOIN tbl_customer c ON c.cus_id = p.cus_id
            LEFT JOIN tbl_pledge_detail pd ON pd.pledge_id = p.pledge_id
            LEFT JOIN tbl_product pr ON pr.pro_id = pd.pro_id
            GROUP BY p.pledge_id
            ORDER BY p.pledge_id DESC
        ";
        $rows = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['status' => 'success', 'data' => $rows]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['status' => 'error', 'error' => $e->getMessage()]);
    }
    exit;
}

if (isset($_POST['load_interest_round_on_load_pledge']) && isset($_POST['pledge_id'])) {
    $pledgeId = $_POST['pledge_id'];

    function toThaiDateOnly($datetimeStr)
    {
        if (empty($datetimeStr) || $datetimeStr == '0000-00-00' || $datetimeStr == '0000-00-00 00:00:00') return "-";
        try {
            $dt = new DateTime($datetimeStr, new DateTimeZone('Asia/Bangkok')); // ✅ เปลี่ยนเป็น Bangkok เลย
        } catch (Exception $e) {
            return "-";
        }
        $thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $day = $dt->format('d');
        $monthThai = $thaiMonths[(int)$dt->format('m') - 1];
        $year = $dt->format('Y') + 543;
        return "{$day}/{$monthThai}/{$year}";
    }

    function toThaiDateTime($datetimeStr)
    {
        if (empty($datetimeStr) || $datetimeStr == '0000-00-00' || $datetimeStr == '0000-00-00 00:00:00') return "-";
        try {
            $dt = new DateTime($datetimeStr, new DateTimeZone('Asia/Bangkok')); // ✅ แก้ตรงนี้ให้ใช้เวลาไทยตรงๆ
        } catch (Exception $e) {
            return "-";
        }
        $thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $day = $dt->format('d');
        $monthThai = $thaiMonths[(int)$dt->format('m') - 1];
        $year = $dt->format('Y') + 543;
        $time = $dt->format('H:i');
        return "{$day}/{$monthThai}/{$year} {$time}";
    }

    try {
        $sql = "
            SELECT
            p.pledge_id,
            p.pledge_date,
            p.cus_id,
            p.pledge_period,
            p.pledge_status,
            p.pledge_end_date,
            p.pledge_cost_total_all,
            p.pledge_cost_start,
            ir.inm_id,
            ir.inm_round,
            ir.inm_start_date,
            ir.inm_end_date,
            ir.inm_pay_date,
            ir.inm_auto_id,
            ir.inm_status,
            ir.inm_cause,
            ir.inm_quantity_money,
            ir.inm_total,
            ir.payment_channel
        FROM tbl_pledge p
        LEFT JOIN tbl_interest_money im ON p.pledge_id = im.pledge_id
        LEFT JOIN tbl_interest_round ir ON im.inm_id = ir.inm_id
        WHERE p.pledge_id = :pledge_id
        ORDER BY ir.inm_round ASC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([':pledge_id' => $pledgeId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $row['pledge_date']     = toThaiDateOnly($row['pledge_date']);
            $row['pledge_end_date'] = toThaiDateOnly($row['pledge_end_date']);
            $row['inm_start_date']  = toThaiDateOnly($row['inm_start_date']);
            $row['inm_end_date']    = toThaiDateOnly($row['inm_end_date']);
            $row['inm_pay_date']    = toThaiDateTime($row['inm_pay_date']);
        }
        unset($row);

        if (count($rows) > 0) {
            echo json_encode([
                'status' => 'success',
                'data' => $rows
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'ไม่พบข้อมูลสำหรับ pledge_id ที่เลือก'
            ]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'error' => $e->getMessage()
        ]);
    }
    exit;
}

if (isset($_POST['load_pledge_interest_one']) && isset($_POST['cus_id'])) {
    $cusId = $_POST['cus_id'];

    // ✅ ฟังก์ชันแปลงวัน/เดือน/ปี เป็นภาษาไทย (ไม่มีเวลา)
    function toThaiDateOnly($datetimeStr)
    {
        if (empty($datetimeStr) || $datetimeStr == '0000-00-00' || $datetimeStr == '0000-00-00 00:00:00') return "-";
        try {
            $dt = new DateTime($datetimeStr, new DateTimeZone('UTC'));
        } catch (Exception $e) {
            return "-";
        }
        $dt->setTimezone(new DateTimeZone('Asia/Bangkok'));
        $thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $day = $dt->format('d');
        $monthThai = $thaiMonths[(int)$dt->format('m') - 1];
        $year = $dt->format('Y') + 543;
        return "{$day}/{$monthThai}/{$year}";
    }

    try {
        $sql = "
            SELECT
                p.pledge_id,
                p.pledge_date,
                p.pledge_cost_start,
                p.pledge_cost_total_all,
                p.cus_id,
                c.cus_fname,
                c.cus_lname,
                GROUP_CONCAT(pr.pro_type_id SEPARATOR ', ') AS product_names
            FROM tbl_pledge p
            LEFT JOIN tbl_customer c ON c.cus_id = p.cus_id
            LEFT JOIN tbl_pledge_detail pd ON pd.pledge_id = p.pledge_id
            LEFT JOIN tbl_product pr ON pr.pro_id = pd.pro_id
            WHERE p.cus_id = :cus_id
            GROUP BY p.pledge_id
            ORDER BY p.pledge_id DESC
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute([':cus_id' => $cusId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // ✅ แปลง pledge_date เป็นวันที่ไทยแบบย่อ
        foreach ($rows as &$row) {
            $row['pledge_date'] = toThaiDateOnly($row['pledge_date']);
        }
        unset($row);

        echo json_encode([
            'status' => 'success',
            'data' => $rows
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'error' => $e->getMessage()
        ]);
    }
    exit;
}

if (isset($_POST['load_interest_round'])) {
    try {
        $sql = "
            SELECT
                p.pledge_id,
                p.pledge_date,
                p.cus_id,
                p.pledge_period,
                p.pledge_status,
                p.pledge_end_date,
                p.pledge_cost_total_all,
                p.pledge_cost_start,
                ir.inm_id,
                ir.pledge_id,
                ir.inm_cause,
                ir.inm_quantity_money,
                ir.inm_total,
                ir.payment_channel,
                ir.inm_round,
                ir.inm_start_date,
                ir.inm_end_date,
                ir.inm_pay_date,
                ir.inm_auto_id,
                ir.inm_status
            FROM tbl_interest_round ir
            LEFT JOIN tbl_pledge p ON p.pledge_id = ir.pledge_id
            LEFT JOIN tbl_interest_money im ON im.inm_id = ir.inm_id
            ORDER BY p.pledge_id DESC, ir.inm_round ASC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'status' => 'success',
            'data' => $rows
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'error' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
        ]);
    }
    exit;
}

//ทดสอบด้านล่าง
// if (isset($_POST['add_pledge'])) {
//     // กำหนด Timezone ไทย
//     date_default_timezone_set('Asia/Bangkok');

//     // รับค่าจาก POST หรือใช้ค่าปัจจุบัน
//     $pledge_date       = $_POST['pledge_date'] ?? date('Y-m-d');  // ถ้าไม่ส่งมา ใช้วันที่ปัจจุบัน
//     $pledge_time_start = $_POST['pledge_time_start'] ?? date('H:i:s'); // ถ้าไม่ส่งมา ใช้เวลาปัจจุบัน

//     $cus_id                = $_POST['cus_id'] ?? null;
//     $pledge_period         = $_POST['pledge_period'] ?? null;
//     $pledge_status         = $_POST['pledge_status'] ?? null;
//     $pledge_cost_total_all = $_POST['pledge_cost_total_all'] ?? null;
//     $pledge_cost_start     = $_POST['pledge_cost_start'] ?? null;

//     $pledge_end_date = null;
//     $pro_ids = $_POST['pro_id'] ?? [];

//     $inm_start_date     = $_POST['inm_start_date'] ?? null;

//     // แก้ไข: ถ้าไม่มี inm_date_pay หรือเป็นค่าว่าง ให้กำหนดเป็น null
//     $inm_date_pay       = isset($_POST['inm_date_pay']) && !empty($_POST['inm_date_pay']) ? $_POST['inm_date_pay'] : null;

//     $inm_status         = $_POST['inm_status'] ?? 0;
//     $inm_quantity_money = $_POST['inm_quantity_money'] ?? 0;
//     $inm_total          = $_POST['inm_total'] ?? 0;
//     $inm_cause          = ($inm_status != '2') ? '-' : ($_POST['inm_cause'] ?? '-');

//     try {
//         $db->beginTransaction();

//         // ✅ เพิ่ม pledge_time_start
//         $stmt1 = $db->prepare("INSERT INTO tbl_pledge (
//             pledge_date, pledge_time_start, cus_id, pledge_period, pledge_status,
//             pledge_end_date, pledge_cost_total_all, pledge_cost_start
//         ) VALUES (
//             :pledge_date, :pledge_time_start, :cus_id, :pledge_period, :pledge_status,
//             :pledge_end_date, :pledge_cost_total_all, :pledge_cost_start
//         )");
//         $stmt1->execute([
//             ':pledge_date'           => $pledge_date,
//             ':pledge_time_start'     => $pledge_time_start,
//             ':cus_id'                => $cus_id,
//             ':pledge_period'         => $pledge_period,
//             ':pledge_status'         => $pledge_status,
//             ':pledge_end_date'       => $pledge_end_date,
//             ':pledge_cost_total_all' => $pledge_cost_total_all,
//             ':pledge_cost_start'     => $pledge_cost_start
//         ]);
//         $pledge_id = $db->lastInsertId();

//         // ✅ แก้ไข: Insert tbl_pledge_detail พร้อม pro_color
//         $stmt2 = $db->prepare("INSERT INTO tbl_pledge_detail (
//             pro_id, pledge_id
//         ) VALUES (
//             :pro_id, :pledge_id
//         )");
//         foreach ($pro_ids as $index => $pro_id) {
//             if (!empty($pro_id)) {

//                 $stmt2->execute([
//                     ':pro_id'    => $pro_id,
//                     ':pledge_id' => $pledge_id
//                 ]);
//             }
//         }

//         // Insert tbl_interest_money
//         $stmt3 = $db->prepare("INSERT INTO tbl_interest_money (
//             pledge_id
//         ) VALUES (
//             :pledge_id
//         )");
//         $stmt3->execute([
//             ':pledge_id' => $pledge_id
//         ]);
//         $inm_id = $db->lastInsertId();

//         // Insert รอบดอกเบี้ย
//         $stmt4 = $db->prepare("INSERT INTO tbl_interest_round (
//             inm_id, inm_round, inm_start_date, inm_end_date, inm_pay_date, inm_cause, inm_quantity_money, inm_total, inm_status
//         ) VALUES (
//             :inm_id, :inm_round, :inm_start_date, :inm_end_date, :inm_pay_date, :inm_cause, :inm_quantity_money, :inm_total, :inm_status
//         )");

//         $current_start_date = new DateTime($inm_start_date);
//         $interval_days = (int)$pledge_period;

//         for ($round = 1; $round <= 10; $round++) {
//             $start_date_str = $current_start_date->format('Y-m-d');
//             $end_date = clone $current_start_date;
//             $end_date->modify("+$interval_days days");
//             $end_date_str = $end_date->format('Y-m-d');

//             $stmt4->execute([
//                 ':inm_id'             => $inm_id,
//                 ':inm_round'          => $round,
//                 ':inm_start_date'     => $start_date_str,
//                 ':inm_end_date'       => $end_date_str,
//                 ':inm_pay_date'       => $inm_date_pay,
//                 ':inm_cause'          => $inm_cause,
//                 ':inm_quantity_money' => $inm_quantity_money,
//                 ':inm_total'          => $inm_total,
//                 ':inm_status'         => $inm_status
//             ]);

//             $current_start_date = $end_date;
//         }

//         $db->commit();

//         echo json_encode([
//             'status' => 'success',
//             'msg' => 'บันทึกข้อมูลสำเร็จ',
//             'pledge_id' => $pledge_id
//         ]);
//     } catch (Exception $e) {
//         if ($db->inTransaction()) $db->rollBack();
//         echo json_encode([
//             'status' => 'error',
//             'error' => $e->getMessage()
//         ]);
//     }
// }

//ข้างบนน่าจะสมบูรณ์กว่ามั้ง

if (isset($_POST['add_pledge'])) {

    // ตั้งค่า Timezone ไทย
    date_default_timezone_set('Asia/Bangkok');

    /* ===============================
       รับค่าจาก POST
    =============================== */
    $pledge_id             = $_POST['pledge_id'] ?? null; // <<< กรอกเอง
    $pledge_date           = $_POST['pledge_date'] ?? date('Y-m-d');
    $pledge_time_start     = $_POST['pledge_time_start'] ?? date('H:i:s');
    $cus_id                = $_POST['cus_id'] ?? null;
    $pledge_period         = $_POST['pledge_period'] ?? null;
    $pledge_status         = $_POST['pledge_status'] ?? null;
    $pledge_cost_total_all = (float)($_POST['pledge_cost_total_all'] ?? 0);
    $pledge_cost_start     = (float)($_POST['pledge_cost_start'] ?? 0);

    $pledge_end_date       = null;
    $pro_ids               = $_POST['pro_id'] ?? [];

    $inm_start_date        = $_POST['inm_start_date'] ?? null;
    $inm_date_pay          = !empty($_POST['inm_date_pay']) ? $_POST['inm_date_pay'] : null;
    $inm_status            = $_POST['inm_status'] ?? 0;
    $inm_quantity_money    = $_POST['inm_quantity_money'] ?? 0;
    $inm_total             = $_POST['inm_total'] ?? 0;
    $payment_channel       = $_POST['payment_channel'] ?? 0;
    $inm_cause             = ($inm_status != '2') ? '-' : ($_POST['inm_cause'] ?? '-');

    try {
        $db->beginTransaction();

        /* ===============================
           ตรวจสอบ pledge_id ซ้ำ
        =============================== */
        if (empty($pledge_id)) {
            throw new Exception('กรุณากรอกเลขใบจำนำ');
        }

        $chk = $db->prepare("SELECT 1 FROM tbl_pledge WHERE pledge_id = :pledge_id");
        $chk->execute([':pledge_id' => $pledge_id]);
        if ($chk->fetch()) {
            throw new Exception('เลขใบจำนำนี้ถูกใช้แล้ว');
        }

        /* ===============================
           1. บันทึกข้อมูลใบจำนำหลัก
        =============================== */
        $stmt1 = $db->prepare("
            INSERT INTO tbl_pledge (
                pledge_id,
                pledge_date,
                pledge_time_start,
                cus_id,
                pledge_period,
                pledge_status,
                pledge_end_date,
                pledge_cost_total_all,
                pledge_cost_start
            ) VALUES (
                :pledge_id,
                :pledge_date,
                :pledge_time_start,
                :cus_id,
                :pledge_period,
                :pledge_status,
                :pledge_end_date,
                :pledge_cost_total_all,
                :pledge_cost_start
            )
        ");

        $stmt1->execute([
            ':pledge_id'             => $pledge_id,
            ':pledge_date'           => $pledge_date,
            ':pledge_time_start'     => $pledge_time_start,
            ':cus_id'                => $cus_id,
            ':pledge_period'         => $pledge_period,
            ':pledge_status'         => $pledge_status,
            ':pledge_end_date'       => $pledge_end_date,
            ':pledge_cost_total_all' => $pledge_cost_total_all,
            ':pledge_cost_start'     => $pledge_cost_start
        ]);

        // เลขสัญญาใบจำนำ
        $contract_no = str_pad($pledge_id, 5, '0', STR_PAD_LEFT);

        /* ===============================
           2. บันทึกรายการสินค้าที่จำนำ
        =============================== */
        $stmt2 = $db->prepare("
            INSERT INTO tbl_pledge_detail (pro_id, pledge_id)
            VALUES (:pro_id, :pledge_id)
        ");

        foreach ($pro_ids as $pro_id) {
            if (!empty($pro_id)) {
                $stmt2->execute([
                    ':pro_id'    => $pro_id,
                    ':pledge_id' => $pledge_id
                ]);
            }
        }

        /* ===============================
           3. สร้างข้อมูลดอกเบี้ย
        =============================== */
        $stmt3 = $db->prepare("
            INSERT INTO tbl_interest_money (pledge_id)
            VALUES (:pledge_id)
        ");
        $stmt3->execute([':pledge_id' => $pledge_id]);
        $inm_id = $db->lastInsertId();

        /* ===============================
           4. บันทึกรอบดอกเบี้ย 10 รอบ
        =============================== */
        $stmt4 = $db->prepare("
            INSERT INTO tbl_interest_round (
                inm_id,
                inm_round,
                inm_start_date,
                inm_end_date,
                inm_pay_date,
                inm_cause,
                inm_quantity_money,
                inm_total,
                inm_status,
                payment_channel
            ) VALUES (
                :inm_id,
                :inm_round,
                :inm_start_date,
                :inm_end_date,
                :inm_pay_date,
                :inm_cause,
                :inm_quantity_money,
                :inm_total,
                :inm_status,
                :payment_channel
            )
        ");

        $current_start_date = new DateTime($inm_start_date);
        $interval_days = (int)$pledge_period;

        for ($round = 1; $round <= 10; $round++) {

            $start_date_str = $current_start_date->format('Y-m-d');
            $end_date = clone $current_start_date;
            $end_date->modify("+{$interval_days} days");

            $stmt4->execute([
                ':inm_id'             => $inm_id,
                ':inm_round'          => $round,
                ':inm_start_date'     => $start_date_str,
                ':inm_end_date'       => $end_date->format('Y-m-d'),
                ':inm_pay_date'       => $inm_date_pay,
                ':inm_cause'          => $inm_cause,
                ':inm_quantity_money' => $inm_quantity_money,
                ':inm_total'          => $inm_total,
                ':inm_status'         => $inm_status,
                ':payment_channel'    => $payment_channel
            ]);

            $current_start_date = $end_date;
        }

        $db->commit();

        // สรุปยอดรายวัน
        checkTodayAllWeek(
            $db,
            [
                'pledge_cost_start'     => $pledge_cost_start,
                'pledge_cost_total_all' => $pledge_cost_total_all
            ],
            $pledge_date,
            'pledge'
        );

        /* ===============================
           5. ส่งผลลัพธ์กลับ
        =============================== */
        echo json_encode([
            'status'      => 'success',
            'msg'         => 'บันทึกข้อมูลสำเร็จ',
            'pledge_id'   => $pledge_id,
            'contract_no' => $contract_no
        ]);
    } catch (Exception $e) {

        if ($db->inTransaction()) {
            $db->rollBack();
        }

        echo json_encode([
            'status' => 'error',
            'error'  => $e->getMessage()
        ]);
    }
}


// if (isset($_POST['load_date_pledge'])) {
//     try {
//         $sql = "
//             SELECT
//                 p.pledge_id,
//                 p.pledge_date,
//                 p.pledge_cost_start,
//                 p.pledge_cost_total_all,
//                 c.cus_fname,
//                 c.cus_lname,
//                 c.cus_phone,
//                 pr.pro_type_id,
//                 ir.inm_status,
//                 ir.inm_end_date,
//                 ir.inm_round
//             FROM tbl_pledge p
//             LEFT JOIN tbl_customer c ON c.cus_id = p.cus_id
//             LEFT JOIN tbl_pledge_detail pd ON pd.pledge_id = p.pledge_id
//             LEFT JOIN tbl_product pr ON pr.pro_id = pd.pro_id
//             LEFT JOIN tbl_interest_money im ON im.pledge_id = p.pledge_id
//             LEFT JOIN tbl_interest_round ir ON ir.inm_id = im.inm_id
//             WHERE ir.inm_status != 1
//             ORDER BY p.pledge_date DESC, ir.inm_round ASC
//         ";

//         $stmt = $db->prepare($sql);
//         $stmt->execute();
//         $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

//         $today = date('Y-m-d');
//         $unique = [];

//         // ฟังก์ชันแปลงวันที่เป็นไทยแบบ dd/เดือนย่อ/ปีพ.ศ. พร้อมเวลา
//         function toThaiDate($datetimeStr)
//         {
//             if ($datetimeStr === null) return null;
//             $dt = new DateTime($datetimeStr, new DateTimeZone('UTC'));
//             $dt->setTimezone(new DateTimeZone('Asia/Bangkok'));
//             $thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $monthIndex = (int)$dt->format('m') - 1;
//             $monthThai = $thaiMonths[$monthIndex];
//             $year = $dt->format('Y') + 543;
//             return "{$day}/{$monthThai}/{$year}";
//         }

//         foreach ($rows as $row) {
//             $key = $row['pledge_id'] . '_' . $row['inm_round'];

//             // เก็บ inm_end_date ดิบก่อนแปลง เพื่อนำมาใช้เปรียบเทียบกับ $today
//             $inmEndDateRaw = $row['inm_end_date'];

//             // แปลงวันที่เป็นไทยและแทนที่ค่าเดิม
//             $row['pledge_date'] = toThaiDate($row['pledge_date']);
//             if (!empty($row['inm_end_date'])) {
//                 $row['inm_end_date'] = toThaiDate($row['inm_end_date']);
//             }

//             // กรองข้อมูลไม่ซ้ำ
//             if (!isset($unique[$key])) {

//                 if ($inmEndDateRaw !== null) {
//                     // เงื่อนไข: แสดงเฉพาะข้อมูลที่วันครบกำหนด <= วันนี้ (ถึงวันชำระหรือเลยกำหนด)
//                     if ($inmEndDateRaw <= $today) {

//                         // กำหนดสถานะการชำระ
//                         if ($inmEndDateRaw === $today) {
//                             $row['payment_status'] = 'ถึงวันชำระแล้ว';
//                         } else {
//                             $row['payment_status'] = 'เลยกำหนดชำระแล้ว';
//                         }

//                         $unique[$key] = $row;
//                     }
//                 }
//             }
//         }

//         echo json_encode([
//             'status' => 'success',
//             'data' => array_values($unique)
//         ]);
//     } catch (Exception $e) {
//         http_response_code(500);
//         echo json_encode([
//             'status' => 'error',
//             'error' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
//         ]);
//     }
//     exit;
// }

//ข้างบนตัวอย่าง

if (isset($_POST['update_payment_status'])) {
    try {
        $pledge_id = $_POST['pledge_id'];
        $inm_round = $_POST['inm_round'];

        // ดึง inm_id จาก pledge_id และ inm_round
        $stmt = $db->prepare("
            SELECT ir.inm_id 
            FROM tbl_interest_round ir
            LEFT JOIN tbl_interest_money im ON ir.inm_id = im.inm_id
            WHERE im.pledge_id = :pledge_id AND ir.inm_round = :inm_round
        ");
        $stmt->execute(['pledge_id' => $pledge_id, 'inm_round' => $inm_round]);
        $inm = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($inm) {
            $update = $db->prepare("UPDATE tbl_interest_round SET inm_status = 1 WHERE inm_id = :inm_id");
            $update->execute(['inm_id' => $inm['inm_id']]);

            echo json_encode(['status' => 'success', 'msg' => 'อัปเดตสถานะการชำระเรียบร้อยแล้ว']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'ไม่พบข้อมูลรอบดอกเบี้ย']);
        }
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'msg' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
    }
    exit;
}

// ✅ อัปเดตสถานะเป็นค้างชำระ (inm_status = 2)
if (isset($_POST['set_pending_payment'])) {
    try {
        $pledge_id = $_POST['pledge_id'];
        $inm_round = $_POST['inm_round'];
        $inm_cause = $_POST['inm_cause'] ?? null;

        // 🔹 หา inm_auto_id ของรอบนั้นสำหรับ pledge_id
        $stmt = $db->prepare("
            SELECT ir.inm_auto_id
            FROM tbl_interest_round ir
            JOIN tbl_interest_money im ON im.inm_id = ir.inm_id
            WHERE im.pledge_id = :pledge_id
              AND ir.inm_round = :inm_round
            LIMIT 1
        ");
        $stmt->execute(['pledge_id' => $pledge_id, 'inm_round' => $inm_round]);
        $inm = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($inm) {
            $update = $db->prepare("
                UPDATE tbl_interest_round 
                SET inm_status = 2, inm_cause = :inm_cause
                WHERE inm_auto_id = :inm_auto_id
            ");
            $update->execute([
                'inm_auto_id' => $inm['inm_auto_id'],
                'inm_cause' => $inm_cause
            ]);
            echo json_encode(['status' => 'success', 'msg' => 'อัปเดตเป็นค้างชำระเรียบร้อยแล้ว']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'ไม่พบข้อมูลรอบดอกเบี้ย']);
        }
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'msg' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
    }
    exit;
}

// ✅ อัปเดตสถานะเป็นชำระแล้ว (inm_status = 1 + payment_channel)
if (isset($_POST['set_paid_payment'])) {
    try {
        // ตั้ง timezone ไทย
        date_default_timezone_set('Asia/Bangkok');

        $pledge_id = $_POST['pledge_id'];
        $inm_round = $_POST['inm_round'];
        $payment_channel = $_POST['payment_channel'];
        $inm_quantity_money = $_POST['inm_quantity_money'] ?? 0;

        // วันที่ชำระ (จาก frontend: YYYY-MM-DD หรือ YYYY-MM-DD HH:mm)
        // วันที่ชำระ
        // วันที่ชำระ
        $post_date = $_POST['pay_date'] ?? '';

        if (!empty($post_date) && $post_date !== 'undefined') {
            // ล้างตัว T ออกให้เป็นช่องว่าง เพื่อให้ strtotime ทำงานได้ 100%
            $clean_date = str_replace('T', ' ', $post_date);
            $inm_pay_date = date('Y-m-d H:i:s', strtotime($clean_date));
        } else {
            // ถ้าไม่มีค่ามาจริงๆ ให้ใช้เวลาปัจจุบันของ Server
            $inm_pay_date = date('Y-m-d H:i:s');
        }
        // 🔹 หา inm_auto_id และยอดเงิน
        $stmt = $db->prepare("
            SELECT ir.inm_auto_id, ir.inm_total, ir.inm_quantity_money
            FROM tbl_interest_round ir
            JOIN tbl_interest_money im ON im.inm_id = ir.inm_id
            WHERE im.pledge_id = :pledge_id
              AND ir.inm_round = :inm_round
            LIMIT 1
        ");
        $stmt->execute([
            'pledge_id' => $pledge_id,
            'inm_round' => $inm_round
        ]);
        $inm = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($inm) {

            // ถ้าไม่ส่งจำนวนเงินมา ใช้ค่าเดิม
            if (empty($inm_quantity_money)) {
                $inm_quantity_money = $inm['inm_quantity_money'] ?? 0;
            }

            // 🔹 อัปเดตรอบดอกเบี้ย
            $update = $db->prepare("
                UPDATE tbl_interest_round 
                SET inm_status = 1,
                    payment_channel = :payment_channel,
                    inm_pay_date = :inm_pay_date,
                    inm_quantity_money = :inm_quantity_money
                WHERE inm_auto_id = :inm_auto_id
            ");
            $update->execute([
                'inm_auto_id' => $inm['inm_auto_id'],
                'payment_channel' => $payment_channel,
                'inm_pay_date' => $inm_pay_date,
                'inm_quantity_money' => $inm_quantity_money
            ]);

            // 🔹 ใช้วันที่ชำระจริง สำหรับ summary
            $summary_date = date('Y-m-d', strtotime($inm_pay_date));

            $stmtCheck = $db->prepare("
                SELECT sum_date 
                FROM tbl_summary_daily 
                WHERE sum_date = ?
            ");
            $stmtCheck->execute([$summary_date]);
            $summary = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if ($summary) {
                // update
                $stmtUpd = $db->prepare("
                    UPDATE tbl_summary_daily
                    SET total_interest = total_interest + :total_interest,
                        total_pledge = total_pledge + :total_pledge,
                        last_update = NOW()
                    WHERE sum_date = :sum_date
                ");
                $stmtUpd->execute([
                    'total_interest' => $inm['inm_total'],
                    'total_pledge' => $inm_quantity_money,
                    'sum_date' => $summary_date
                ]);
            } else {
                // insert ใหม่
                $stmtIns = $db->prepare("
                    INSERT INTO tbl_summary_daily
                    (sum_date, total_interest, total_pledge, total_all, total_income, total_expense, last_update)
                    VALUES (:sum_date, :total_interest, :total_pledge, 0, 0, 0, NOW())
                ");
                $stmtIns->execute([
                    'sum_date' => $summary_date,
                    'total_interest' => $inm['inm_total'],
                    'total_pledge' => $inm_quantity_money
                ]);
            }

            echo json_encode([
                'status' => 'success',
                'msg' => 'บันทึกการชำระเรียบร้อยแล้ว',
                'pay_date' => $inm_pay_date
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'msg' => 'ไม่พบข้อมูลรอบดอกเบี้ย'
            ]);
        }
    } catch (Exception $e) {
        echo json_encode([
            'status' => 'error',
            'msg' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
        ]);
    }
    exit;
}


if (isset($_POST['load_date_pledge'])) {
    try {
        date_default_timezone_set('Asia/Bangkok');

        $sql = "
            SELECT 
                p.pledge_id, 
                p.pledge_date, 
                p.pledge_status, 
                p.pledge_cost_start, 
                p.pledge_cost_total_all,
                c.cus_id, 
                c.cus_fname, 
                c.cus_lname, 
                c.cus_phone,
                c.cus_card_id,
                c.cus_image,
                c.cus_address,
                c.cus_province,
                c.cus_district,
                c.cus_subdistrict,
                pr.pro_status,  
                pr.pro_type_id,
                pr.pro_id,         
                pr.pro_detail,
                ir.inm_status, 
                ir.inm_start_date, 
                ir.inm_end_date, 
                ir.inm_round, 
                ir.inm_total, 
                ir.inm_cause, 
                ir.inm_pay_date
            FROM tbl_pledge p
            LEFT JOIN tbl_customer c ON c.cus_id = p.cus_id
            LEFT JOIN tbl_pledge_detail pd ON pd.pledge_id = p.pledge_id
            LEFT JOIN tbl_product pr ON pr.pro_id = pd.pro_id
            LEFT JOIN tbl_interest_money im ON im.pledge_id = p.pledge_id
            LEFT JOIN tbl_interest_round ir ON ir.inm_id = im.inm_id
            WHERE ir.inm_status NOT IN (7)
            ORDER BY c.cus_fname ASC, p.pledge_id ASC, ir.inm_round ASC
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $today = date('Y-m-d');
        $unique = [];

        /* ---------- ฟังก์ชันแปลงวันที่ ---------- */
        if (!function_exists('toThaiDate')) {
            function toThaiDate($datetimeStr)
            {
                if (!$datetimeStr || $datetimeStr == '0000-00-00') return "-";
                $dt = new DateTime($datetimeStr);
                $thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
                return $dt->format('d') . "/" . $thaiMonths[(int)$dt->format('m') - 1] . "/" . ($dt->format('Y') + 543);
            }
        }

        if (!function_exists('toThaiDateTime')) {
            function toThaiDateTime($datetimeStr)
            {
                if (!$datetimeStr || $datetimeStr == '0000-00-00 00:00:00') return null;
                $dt = new DateTime($datetimeStr);
                $thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
                return $dt->format('d') . "/" . $thaiMonths[(int)$dt->format('m') - 1] . "/" . ($dt->format('Y') + 543) . " " . $dt->format('H:i') . " น.";
            }
        }

        foreach ($rows as $row) {
            $key = $row['pledge_id'] . '_' . $row['inm_round'];
            $current_pro_detail = !empty($row['pro_detail']) ? $row['pro_detail'] : 'ไม่ระบุชื่อสินค้า';

            // ถ้ามี Key นี้อยู่แล้ว (แสดงว่าเป็นสินค้าชิ้นที่ 2 หรือ 3 ในรอบเดียวกัน)
            if (isset($unique[$key])) {
                // ตรวจสอบว่าชื่อสินค้านี้ยังไม่มีในรายการเดิม ค่อยเพิ่มเข้าไป (ป้องกันซ้ำ)
                if (strpos($unique[$key]['pro_detail'], $current_pro_detail) === false) {
                    $unique[$key]['pro_detail'] .= ", " . $current_pro_detail;
                }
                continue; // ข้ามการคำนวณด้านล่างไปเพราะทำไปแล้วในชิ้นแรก
            }

            // 1. แปลงวันที่
            $row['pledge_date_thai'] = toThaiDate($row['pledge_date']);
            $row['inm_start_date_thai'] = toThaiDate($row['inm_start_date']);
            $row['inm_end_date_thai'] = toThaiDate($row['inm_end_date']);
            $row['inm_pay_date_thai'] = toThaiDateTime($row['inm_pay_date']);
            $row['pro_detail'] = $current_pro_detail;

            // 2. ตรวจสอบสถานะจาก pro_status
            $pStatus = (isset($row['pro_status']) && $row['pro_status'] !== null)
                ? (int)$row['pro_status']
                : (int)$row['pledge_status'];

            $row['pledge_status'] = $pStatus;
            $row['is_closed'] = in_array($pStatus, [0, 2, 3]);

            if ($pStatus === 0) {
                $row['pledge_status_label'] = 'ไถ่ถอนแล้ว';
                $row['status_color_class'] = 'bg-green-600 border-green-700 text-white';
            } elseif ($pStatus === 2) {
                $row['pledge_status_label'] = 'หลุดบิล';
                $row['status_color_class'] = 'bg-orange-500 border-orange-600 text-white animate-pulse';
            } elseif ($pStatus === 3) {
                $row['pledge_status_label'] = 'ขายขาด';
                $row['status_color_class'] = 'bg-red-700 border-red-800 text-white';
            } else {
                $row['pledge_status_label'] = 'กําลังขายฝาก';
                $row['status_color_class'] = 'bg-white border-blue-400 text-blue-600';
            }

            // 3. จัดการสถานะรายรอบ (Action)
            $roundStatus = (int)$row['inm_status'];
            if ($row['is_closed']) {
                $row['action_text'] = $row['pledge_status_label'];
                $row['action_color'] = ($pStatus === 0) ? 'text-green-600' : 'text-red-600';
            } else {
                if ($roundStatus === 1) {
                    $row['action_text'] = 'ชำระแล้ว';
                    $row['action_color'] = 'text-green-600';
                } else {
                    $row['action_text'] = 'ค้างชำระ';
                    $row['action_color'] = 'text-orange-500';

                    if (!empty($row['inm_end_date'])) {
                        $todayObj = new DateTime($today);
                        $endObj = new DateTime($row['inm_end_date']);
                        $diff = (int)$endObj->diff($todayObj)->format('%r%a');

                        if ($diff > 0) {
                            $row['due_alert'] = 'เลยกำหนด ' . $diff . ' วัน';
                        } elseif ($diff === 0) {
                            $row['due_alert'] = 'ต้องชำระวันนี้';
                        } else {
                            $row['due_alert'] = 'เหลืออีก ' . abs($diff) . ' วัน';
                        }
                    }
                }
            }

            $unique[$key] = $row;
        }

        echo json_encode([
            'status' => 'success',
            'data' => array_values($unique)
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
    exit;
}
// ตรวจสอบว่ามีการส่งค่า `save_interest` และ `pledge_id` หรือไม่
// if (isset($_POST['save_interest']) && isset($_POST['pledge_id']) && isset($_POST['updates'])) {
//     $pledgeId = $_POST['pledge_id'];
//     // รับข้อมูลที่ส่งมาในรูปแบบ JSON
//     $updates = json_decode($_POST['updates'], true);

//     // ตรวจสอบข้อมูลว่าเป็น array หรือไม่
//     if (!$updates || !is_array($updates)) {
//         echo json_encode(['status' => 'error', 'error' => 'ข้อมูลอัปเดตไม่ถูกต้อง']);
//         exit;
//     }

//     try {
//         $db->beginTransaction();

//         $updatedRows = []; // เก็บข้อมูลเฉพาะแถวที่ถูกแก้ไข

//         foreach ($updates as $item) {
//             if (!isset($item['inm_auto_id'], $item['inm_id'])) {
//                 throw new Exception('ข้อมูลไม่ครบถ้วน: inm_auto_id หรือ inm_id หายไป');
//             }

//             $inm_auto_id = $item['inm_auto_id'];

//             $sqlRound = "UPDATE tbl_interest_round SET 
//                 inm_cause = :inm_cause,
//                 inm_quantity_money = :inm_quantity_money,
//                 inm_total = :inm_total,
//                 inm_status = :inm_status";

//             if (isset($item['inm_pay_date']) && !empty($item['inm_pay_date']) && strtolower($item['inm_pay_date']) !== 'null' && $item['inm_pay_date'] !== '-') {
//                 $sqlRound .= ", inm_pay_date = :inm_pay_date";
//             }

//             $sqlRound .= " WHERE inm_auto_id = :inm_auto_id";

//             $stmtRound = $db->prepare($sqlRound);

//             $params = [
//                 ':inm_cause' => $item['inm_cause'] ?? '',
//                 ':inm_quantity_money' => $item['inm_quantity_money'] ?? 0,
//                 ':inm_total' => $item['inm_total'] ?? 0,
//                 ':inm_status' => $item['inm_status'] ?? 0,
//                 ':inm_auto_id' => $inm_auto_id
//             ];

//             if (isset($item['inm_pay_date']) && !empty($item['inm_pay_date']) && strtolower($item['inm_pay_date']) !== 'null' && $item['inm_pay_date'] !== '-') {
//                 $params[':inm_pay_date'] = $item['inm_pay_date'];
//             }

//             $resRound = $stmtRound->execute($params);

//             if (!$resRound) {
//                 throw new Exception("อัปเดต tbl_interest_round ล้มเหลวสำหรับ inm_auto_id = $inm_auto_id");
//             }

//             // เก็บแถวที่ถูกแก้ไขสำหรับสรุปยอด
//             $updatedRows[] = [
//                 'inm_auto_id' => $inm_auto_id,
//                 'inm_quantity_money' => $item['inm_quantity_money'] ?? 0,
//                 'inm_total' => $item['inm_total'] ?? 0
//             ];
//         }

//         // Commit ก่อนค่อยเรียกฟังก์ชันสรุปยอด
//         $db->commit();

//         // เรียกสรุปยอดเฉพาะแถวที่แก้ไข
//         checkTodayAllWeek($db, $updatedRows);

//         echo json_encode(['status' => 'success']);

//     } catch (Exception $e) {
//         $db->rollBack();
//         http_response_code(500);
//         echo json_encode(['status' => 'error', 'error' => $e->getMessage()]);
//     }
//     exit;
// }

if (isset($_POST['save_interest']) && isset($_POST['pledge_id']) && isset($_POST['updates'])) {
    $pledgeId = $_POST['pledge_id'];

    // รับข้อมูลที่ส่งมาในรูปแบบ JSON
    $updates = json_decode($_POST['updates'], true);

    if (!$updates || !is_array($updates)) {
        echo json_encode(['status' => 'error', 'error' => 'ข้อมูลอัปเดตไม่ถูกต้อง']);
        exit;
    }

    try {
        $db->beginTransaction();

        $updatedRows = []; // เก็บแถวที่มีการแก้ไขจริง

        foreach ($updates as $item) {
            if (!isset($item['inm_auto_id'], $item['inm_id'])) {
                throw new Exception('ข้อมูลไม่ครบถ้วน: inm_auto_id หรือ inm_id หายไป');
            }

            $inm_auto_id = $item['inm_auto_id'];

            // ดึงค่าปัจจุบันจากฐานข้อมูล
            $stmtCheck = $db->prepare("SELECT inm_quantity_money, inm_total FROM tbl_interest_round WHERE inm_auto_id = ?");
            $stmtCheck->execute([$inm_auto_id]);
            $current = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            $newQuantity = (float)($item['inm_quantity_money'] ?? 0);
            $newTotal = (float)($item['inm_total'] ?? 0);

            // เช็คว่าแก้ไขจริงหรือไม่
            if ($newQuantity != (float)$current['inm_quantity_money'] || $newTotal != (float)$current['inm_total']) {

                // อัปเดต tbl_interest_round
                $sqlRound = "UPDATE tbl_interest_round SET 
                    inm_cause = :inm_cause,
                    inm_quantity_money = :inm_quantity_money,
                    inm_total = :inm_total,
                    payment_channel = :payment_channel,
                    inm_status = :inm_status";

                if (isset($item['inm_pay_date']) && !empty($item['inm_pay_date']) && strtolower($item['inm_pay_date']) !== 'null' && $item['inm_pay_date'] !== '-') {
                    $sqlRound .= ", inm_pay_date = :inm_pay_date";
                }

                $sqlRound .= " WHERE inm_auto_id = :inm_auto_id";

                $stmtRound = $db->prepare($sqlRound);
                $params = [
                    ':inm_cause' => $item['inm_cause'] ?? '',
                    ':inm_quantity_money' => $newQuantity,
                    ':inm_total' => $newTotal,
                    ':inm_status' => $item['inm_status'] ?? 0,
                    'payment_channel' => $item['payment_channel'] ?? 0,
                    ':inm_auto_id' => $inm_auto_id
                ];

                if (isset($item['inm_pay_date']) && !empty($item['inm_pay_date']) && strtolower($item['inm_pay_date']) !== 'null' && $item['inm_pay_date'] !== '-') {
                    $params[':inm_pay_date'] = $item['inm_pay_date'];
                }

                $stmtRound->execute($params);

                // เก็บแถวที่ถูกแก้ไข
                $updatedRows[$inm_auto_id] = [
                    'inm_quantity_money' => $newQuantity,
                    'inm_total' => $newTotal
                ];
            }
        }

        // Commit การแก้ไข tbl_interest_round ก่อน
        $db->commit();

        // เรียกใช้งาน checkTodayAllWeek เฉพาะแถวที่เปลี่ยน
        if (!empty($updatedRows)) {
            checkTodayAllWeek($db, $updatedRows);
        }

        echo json_encode(['status' => 'success']);
    } catch (Exception $e) {
        $db->rollBack();
        http_response_code(500);
        echo json_encode(['status' => 'error', 'error' => $e->getMessage()]);
    }
    exit;
}


if (isset($_POST['update_interest']) && isset($_POST['pledge_id'])) {
    $pledgeId = $_POST['pledge_id'];

    if (empty($pledgeId)) {
        echo json_encode(['status' => 'error', 'error' => 'ไม่พบ Pledge ID']);
        exit;
    }

    // ✅ ฟังก์ชันแปลงวันเดือนปีและเวลาเป็นรูปแบบไทย
    function toThaiDateTime($datetimeStr)
    {
        if (empty($datetimeStr) || $datetimeStr == '0000-00-00' || $datetimeStr == '0000-00-00 00:00:00') return "-";
        try {
            $dt = new DateTime($datetimeStr, new DateTimeZone('UTC'));
        } catch (Exception $e) {
            return "-";
        }
        $dt->setTimezone(new DateTimeZone('Asia/Bangkok'));
        $thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $day = $dt->format('d');
        $monthThai = $thaiMonths[(int)$dt->format('m') - 1];
        $year = $dt->format('Y') + 543;
        return "{$day}/{$monthThai}/{$year}";
    }

    try {
        // ✅ ดึงข้อมูลดอกเบี้ย
        $sql = "
            SELECT
                p.pledge_id,
                im.inm_id,
                ir.inm_round,
                ir.inm_start_date,
                ir.inm_end_date,
                ir.inm_pay_date,
                ir.inm_auto_id,
                ir.inm_status,
                ir.inm_cause,
                ir.inm_quantity_money,
                ir.inm_total,
                ir.payment_channel
            FROM tbl_pledge p
            JOIN tbl_interest_money im ON im.pledge_id = p.pledge_id
            JOIN tbl_interest_round ir ON ir.inm_id = im.inm_id
            WHERE p.pledge_id = :pledge_id
            ORDER BY ir.inm_round ASC
        ";
        $stmt = $db->prepare($sql);
        $stmt->execute([':pledge_id' => $pledgeId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // ✅ แปลงวันที่ให้อยู่ในรูปแบบไทย
        foreach ($rows as &$row) {
            $row['inm_start_date'] = toThaiDateTime($row['inm_start_date']);
            $row['inm_end_date']   = toThaiDateTime($row['inm_end_date']);
            $row['inm_pay_date']   = toThaiDateTime($row['inm_pay_date']);
        }
        unset($row);

        // ✅ ดึงข้อมูล product ทั้งหมด พร้อม pro_type_id และ pro_detail
        $sqlProduct = "
            SELECT pr.pro_type_id, pr.pro_detail
            FROM tbl_pledge_detail pd
            JOIN tbl_product pr ON pr.pro_id = pd.pro_id
            WHERE pd.pledge_id = :pledge_id
        ";
        $stmtProduct = $db->prepare($sqlProduct);
        $stmtProduct->execute([':pledge_id' => $pledgeId]);
        $productData = $stmtProduct->fetchAll(PDO::FETCH_ASSOC);

        // ✅ ส่งกลับ JSON ทั้งหมด รวม pro_detail ไว้ในแต่ละ product_data แล้ว
        echo json_encode([
            'status' => 'success',
            'data' => $rows,
            'product_data' => $productData
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'error' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
        ]);
    }
    exit;
}

if (isset($_POST['edit_pay_money'])) {
    $pledge_id = $_POST['pledge_id'] ?? null;
    $pledge_details = json_decode($_POST['pledge_details'], true) ?? [];

    if (!$pledge_id || empty($pledge_details)) {
        echo json_encode(['status' => 'error', 'msg' => 'ข้อมูลไม่ถูกต้อง']);
        exit;
    }

    try {
        $db->beginTransaction();

        // แก้ไขข้อมูลใน tbl_pledge_interest
        foreach ($pledge_details as $detail) {
            $stmt = $db->prepare("UPDATE tbl_pledge_interest SET 
                                inm_cause = :inm_cause,
                                inm_quantity_money = :inm_quantity_money,
                                inm_total = :inm_total,
                                payment_channel = :payment_channel,
                                inm_status = :inm_status
                                WHERE inm_auto_id = :inm_auto_id");

            $stmt->execute([
                ':inm_auto_id' => $detail['inm_auto_id'],
                ':inm_cause' => $detail['inm_cause'],
                ':inm_quantity_money' => $detail['inm_quantity_money'],
                ':inm_total' => $detail['inm_total'],
                ':payment_channel' => $detail['payment_channel'],
                ':inm_status' => $detail['inm_status']
            ]);
        }

        $db->commit();
        echo json_encode(['status' => 'success', 'msg' => 'บันทึกข้อมูลสำเร็จ']);
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode(['status' => 'error', 'msg' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
    }
}

if (isset($_POST['edit_pay_money'])) {
    $pledge_id              = $_POST['pledge_id'] ?? null;
    $pledge_date            = $_POST['pledge_date'] ?? null;
    $cus_id                 = $_POST['cus_id'] ?? null;
    $pledge_period          = $_POST['pledge_period'] ?? null;
    $pledge_status          = $_POST['pledge_status'] ?? null;
    $pledge_end_date        = $_POST['pledge_end_date'] ?? null;
    $pledge_cost_total_all  = $_POST['pledge_cost_total_all'] ?? null;
    $pledge_cost_start      = $_POST['pledge_cost_start'] ?? null;
    $pledge_time_start      = $_POST['pledge_time_start'] ?? date('H:i:s'); // ✅ เพิ่มตรงนี้

    $pledge_details         = $_POST['pledge_details'] ?? [];
    $product_details        = $_POST['product_details'] ?? [];

    try {
        $db->beginTransaction();

        // ✅ แก้ไขข้อมูลใน tbl_pledge เพิ่ม pledge_time_start
        $stmt1 = $db->prepare("UPDATE tbl_pledge 
                               SET pledge_date = :pledge_date,
                                   cus_id = :cus_id,
                                   pledge_period = :pledge_period,
                                   pledge_status = :pledge_status,
                                   pledge_end_date = :pledge_end_date,
                                   pledge_cost_total_all = :pledge_cost_total_all,
                                   pledge_cost_start = :pledge_cost_start,
                                   pledge_time_start = :pledge_time_start
                               WHERE pledge_id = :pledge_id");
        $stmt1->execute([
            ':pledge_id'            => $pledge_id,
            ':pledge_date'          => $pledge_date,
            ':cus_id'               => $cus_id,
            ':pledge_period'        => $pledge_period,
            ':pledge_status'        => $pledge_status,
            ':pledge_end_date'      => $pledge_end_date,
            ':pledge_cost_total_all' => $pledge_cost_total_all,
            ':pledge_cost_start'    => $pledge_cost_start,
            ':pledge_time_start'    => $pledge_time_start // ✅ เพิ่ม bind parameter
        ]);

        // แก้ไขข้อมูลใน tbl_pledge_detail
        foreach ($pledge_details as $detail) {
            $stmt2 = $db->prepare("UPDATE tbl_pledge_detail 
                                   SET pro_id = :pro_id
                                   WHERE pledd_id = :pledd_id AND pledge_id = :pledge_id");
            $stmt2->execute([
                ':pledd_id'   => $detail['pledd_id'],
                ':pro_id'     => $detail['pro_id'],
                ':pledge_id'  => $pledge_id
            ]);
        }

        // ✅ แก้ไขข้อมูลใน tbl_product เพิ่ม pro_color
        foreach ($product_details as $product) {
            $stmt3 = $db->prepare("UPDATE tbl_product 
                                   SET pro_type_id = :pro_type_id,
                                       pro_detail = :pro_detail,
                                       pro_day_in = :pro_day_in,
                                       pro_cost = :pro_cost,
                                       pro_quantity = :pro_quantity,
                                       pro_img_id = :pro_img_id,
                                       pro_status = :pro_status,
                                       pro_condition = :pro_condition,
                                       pro_defect_detail = :pro_defect_detail,
                                       pro_brand = :pro_brand,
                                       pro_name_brand = :pro_name_brand,
                                       pro_version = :pro_version,
                                       pro_version_mark = :pro_version_mark,
                                       pro_cost_end = :pro_cost_end,
                                       pro_color = :pro_color,
                                       pro_status_pledge = :pro_status_pledge
                                   WHERE pro_id = :pro_id");
            $stmt3->execute([
                ':pro_id'             => $product['pro_id'],
                ':pro_type_id'        => $product['pro_type_id'],
                ':pro_detail'         => $product['pro_detail'],
                ':pro_day_in'         => $product['pro_day_in'],
                ':pro_cost'           => $product['pro_cost'],
                ':pro_quantity'       => $product['pro_quantity'],
                ':pro_img_id'         => $product['pro_img_id'],
                ':pro_status'         => $product['pro_status'],
                ':pro_condition'      => $product['pro_condition'],
                ':pro_defect_detail'  => $product['pro_defect_detail'],
                ':pro_brand'          => $product['pro_brand'],
                ':pro_name_brand'     => $product['pro_name_brand'],
                ':pro_version'        => $product['pro_version'],
                ':pro_version_mark'   => $product['pro_version_mark'],
                ':pro_cost_end'       => $product['pro_cost_end'],
                ':pro_color'          => $product['pro_color'],
                ':pro_status_pledge'  => $product['pro_status_pledge']
            ]);
        }

        $db->commit();

        echo json_encode([
            'status' => 'success',
            'msg'    => 'แก้ไขข้อมูลสำเร็จ'
        ]);
    } catch (Exception $e) {
        if ($db->inTransaction()) $db->rollBack();

        echo json_encode([
            'status' => 'error',
            'error'  => $e->getMessage()
        ]);
    }
}

if (isset($_POST['load_all_pledge_and_interest'])) {
    header('Content-Type: application/json; charset=utf-8');

    function toThaiDateTime($datetimeStr)
    {
        if ($datetimeStr === null) return null;
        $dt = new DateTime($datetimeStr);
        $thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $day = $dt->format('d');
        $monthIndex = (int)$dt->format('m') - 1;
        $monthThai = $thaiMonths[$monthIndex];
        $year = $dt->format('Y') + 543;
        $time = $dt->format('H:i');
        return $day . '/' . $monthThai . '/' . $year . ' ' . $time . ' น.';
    }

    function toThaiDate($datetimeStr)
    {
        if ($datetimeStr === null) return null;
        $dt = new DateTime($datetimeStr);
        $thaiMonths = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $day = $dt->format('d');
        $monthIndex = (int)$dt->format('m') - 1;
        $monthThai = $thaiMonths[$monthIndex];
        $year = $dt->format('Y') + 543;
        return $day . '/' . $monthThai . '/' . $year;
    }

    function toThaiTimeOnly($timeStr)
    {
        if ($timeStr === null) return null;
        $dt = new DateTime($timeStr);
        return $dt->format('H:i') . ' น.';
    }

    $sql = "
    SELECT
        -- ข้อมูลสัญญา (Pledge)
        p.pledge_id,
        p.pledge_date,
        p.pledge_time_start,
        p.cus_id,
        p.pledge_period,
        p.pledge_status,
        p.pledge_end_date,
        p.pledge_cost_total_all,
        p.pledge_cost_start,

        -- ข้อมูลลูกค้า (Customer)
        c.cus_fname,
        c.cus_lname,
        c.cus_card_id,
        c.cus_phone,
        c.cus_image,
        c.cus_status AS cus_status_flag,
        c.cus_mark,
        c.cus_problem,
        c.cus_time_problem,
        c.cus_address,
        c.cus_province,
        c.cus_district,
        c.cus_subdistrict,

        -- ข้อมูลรายละเอียดการจำนำ (Pledge Detail)
        pd.pledd_id,
        pd.pro_id AS pd_pro_id,

        -- ข้อมูลสินค้า (Product)
        pr.pro_id,
        pr.pro_type_id,
        pr.pro_detail,
        pr.pro_day_in,
        pr.pro_quantity,
        pr.pro_img_id,
        pr.pro_status,
        pr.pro_condition,
        pr.pro_defect_detail,
        pr.pro_brand,
        pr.pro_version,
        pr.pro_version_mark,
        pr.pro_cost_end,
        pr.pro_name_brand,
        pr.pro_cost,
        pr.pro_color,
        pr.pro_status_pledge,

        -- ข้อมูลจาก Log การขาย/ไถ่ถอน (Sold Log)
        psl.update_date AS log_action_date, 
        psl.new_price AS log_sold_price, 

        -- ข้อมูลดอกเบี้ย (Interest Money)
        im.inm_id AS im_inm_id,
        im.pledge_id AS im_pledge_id,

        -- รอบการจ่ายดอกเบี้ย (Interest Round)
        ir.inm_round,
        ir.inm_start_date,
        ir.inm_end_date,
        ir.inm_pay_date,
        ir.inm_auto_id,
        ir.inm_status AS ir_status_flag,
        ir.inm_cause,
        ir.inm_quantity_money,
        ir.inm_total,
        ir.payment_channel

    FROM tbl_pledge p
    LEFT JOIN tbl_customer c ON p.cus_id = c.cus_id
    LEFT JOIN tbl_pledge_detail pd ON p.pledge_id = pd.pledge_id
    LEFT JOIN tbl_product pr ON pd.pro_id = pr.pro_id
    LEFT JOIN tbl_product_sold_log psl ON pr.pro_id = psl.pro_id AND p.pledge_id = psl.pledge_id 
    LEFT JOIN tbl_interest_money im ON p.pledge_id = im.pledge_id
    LEFT JOIN tbl_interest_round ir ON im.inm_id = ir.inm_id
    ORDER BY p.pledge_id DESC, pd.pledd_id, ir.inm_round ASC
";

    try {
        $stmt = $db->prepare($sql);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = [];
        foreach ($rows as $row) {
            $pid = $row['pledge_id'];

            if (!isset($result[$pid])) {
                $result[$pid] = [
                    'pledge_id'             => $pid,
                    'pledge_date'           => toThaiDate($row['pledge_date']),
                    'pledge_time_start'     => toThaiTimeOnly($row['pledge_time_start']),
                    'cus_id'                => $row['cus_id'],
                    'pledge_period'         => $row['pledge_period'],
                    'pledge_status'         => $row['pledge_status'],
                    'pledge_end_date'       => toThaiDateTime($row['pledge_end_date']),
                    'pledge_cost_total_all' => $row['pledge_cost_total_all'],
                    'pledge_cost_start'     => $row['pledge_cost_start'],

                    'cus_fname'             => $row['cus_fname'],
                    'cus_lname'             => $row['cus_lname'],
                    'cus_card_id'           => $row['cus_card_id'],
                    'cus_phone'             => $row['cus_phone'],
                    'cus_image'             => $row['cus_image'],
                    'cus_status_flag'       => $row['cus_status_flag'],
                    'cus_mark'              => $row['cus_mark'],
                    'cus_problem'           => $row['cus_problem'],
                    'cus_time_problem'      => toThaiDateTime($row['cus_time_problem']),
                    'cus_address'           => $row['cus_address'],
                    'cus_province'          => $row['cus_province'],     // ✅ เพิ่มใหม่
                    'cus_district'          => $row['cus_district'],     // ✅ เพิ่มใหม่
                    'cus_subdistrict'       => $row['cus_subdistrict'],  // ✅ เพิ่มใหม่

                    'products'              => [],
                    'interest_rounds'       => []
                ];
            }

            if ($row['pd_pro_id'] !== null) {
                $productExists = false;
                foreach ($result[$pid]['products'] as $prod) {
                    if ($prod['pro_id'] == $row['pd_pro_id']) {
                        $productExists = true;
                        break;
                    }
                }

                if (!$productExists) {
                    // ตรวจสอบก่อนว่ามีวันที่จาก Log หรือไม่ ถ้าไม่มีให้ใช้ pro_cost_end เป็นค่าสำรอง (Fallback)
                    $displayDate = !empty($row['log_action_date'])
                        ? toThaiDateTime($row['log_action_date'])
                        : toThaiDateTime($row['pro_cost_end']);

                    $result[$pid]['products'][] = [
                        'pro_id'            => $row['pd_pro_id'],
                        'pro_type_id'       => $row['pro_type_id'],
                        'pro_detail'        => $row['pro_detail'],
                        'pro_day_in'        => $row['pro_day_in'],
                        'pro_quantity'      => $row['pro_quantity'],
                        'pro_img_id'        => $row['pro_img_id'],
                        'pro_status'        => (string)$row['pro_status'], // แปลงเป็น string กันพลาดตอนเช็คใน JS

                        //  ใช้ชื่อคีย์ให้ชัดเจน และจัดการค่าว่าง
                        'action_date'       => $displayDate,
                        'sold_price'        => $row['log_sold_price'] ?? $row['pro_cost_end_price'] ?? 0,

                        'pro_condition'     => $row['pro_condition'],
                        'pro_defect_detail' => $row['pro_defect_detail'],
                        'pro_brand'         => $row['pro_brand'],
                        'pro_version'       => $row['pro_version'],
                        'pro_version_mark'  => $row['pro_version_mark'],
                        'pro_cost_end'      => $row['pro_cost_end'],
                        'pro_name_brand'    => $row['pro_name_brand'],
                        'pro_cost'          => $row['pro_cost'],
                        'pro_color'         => $row['pro_color'],
                        'pro_status_pledge' => $row['pro_status_pledge']
                    ];
                }
            }

            if ($row['im_inm_id'] !== null && $row['ir_status_flag'] !== null) {
                $roundExists = false;
                foreach ($result[$pid]['interest_rounds'] as $round) {
                    if ($round['inm_round'] == $row['inm_round'] && $round['inm_auto_id'] == $row['inm_auto_id']) {
                        $roundExists = true;
                        break;
                    }
                }
                if (!$roundExists) {
                    $result[$pid]['interest_rounds'][] = [
                        'inm_id'             => $row['im_inm_id'],
                        'inm_round'          => $row['inm_round'],
                        'inm_start_date'     => toThaiDate($row['inm_start_date']),
                        'inm_end_date'       => toThaiDate($row['inm_end_date']),
                        'inm_pay_date'       => toThaiDateTime($row['inm_pay_date']),
                        'inm_auto_id'        => $row['inm_auto_id'],
                        'inm_status'         => $row['ir_status_flag'],
                        'inm_cause'          => $row['inm_cause'],
                        'inm_quantity_money' => $row['inm_quantity_money'],
                        'inm_total'          => $row['inm_total'],
                        'payment_channel'    => $row['payment_channel']
                    ];
                }
            }
        }

        echo json_encode([
            'status' => 'success',
            'data'   => array_values($result)
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'error'  => $e->getMessage()
        ]);
    }
    exit;
}


if (isset($_POST['edit_pledge']) && isset($_POST['pledge_id'])) {
    $pledgeId = $_POST['pledge_id'];

    // --- ฟังก์ชันแปลงวันเวลา (ไม่แก้ไข) ---
    function toThaiDate($datetimeStr)
    {
        if (empty($datetimeStr)) return "-";
        $dt = new DateTime($datetimeStr);
        $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $day = $dt->format('d');
        $month = $months[(int)$dt->format('m') - 1];
        $year = (int)$dt->format('Y') + 543;
        return "$day/$month/$year";
    }

    function toThaiDateTime($datetimeStr)
    {
        if (empty($datetimeStr)) return "-";
        $dt = new DateTime($datetimeStr);
        $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
        $day = $dt->format('d');
        $month = $months[(int)$dt->format('m') - 1];
        $year = (int)$dt->format('Y') + 543;
        $time = $dt->format('H:i:s');
        return "$day/$month/$year $time น.";
    }

    function fromThaiDateToYmd($thaiDate)
    {
        if (empty($thaiDate) || $thaiDate == '-') return null;
        $months = [
            'ม.ค.' => 1,
            'ก.พ.' => 2,
            'มี.ค.' => 3,
            'เม.ย.' => 4,
            'พ.ค.' => 5,
            'มิ.ย.' => 6,
            'ก.ค.' => 7,
            'ส.ค.' => 8,
            'ก.ย.' => 9,
            'ต.ค.' => 10,
            'พ.ย.' => 11,
            'ธ.ค.' => 12
        ];
        $parts = explode('/', $thaiDate);
        if (count($parts) !== 3) return null;
        $day = intval($parts[0]);
        $monthThai = trim($parts[1]);
        $yearThai = intval($parts[2]);
        if (!isset($months[$monthThai])) return null;
        $month = $months[$monthThai];
        $year = $yearThai - 543;
        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }

    try {
        $db->beginTransaction();

        // ดึงข้อมูลเดิมจากฐานข้อมูล
        $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
        $stmt->execute([$pledgeId]);
        $oldPledge = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$oldPledge) throw new Exception("ไม่พบข้อมูล Pledge ID: $pledgeId");

        $hasUpdateData = false;
        $updateFields = [];
        $updateParams = [];

        $fieldsToCheck = [
            'pledge_date',
            'pledge_end_date',
            'pledge_status',
            'pledge_period',
            'pledge_cost_total_all',
            'pledge_cost_start',
            'pledge_time_start',
        ];

        $newPledgeDate = $oldPledge['pledge_date'];
        $pledgePeriod = $oldPledge['pledge_period'];

        foreach ($fieldsToCheck as $field) {
            if (isset($_POST[$field]) && $_POST[$field] !== '') {
                $newVal = $_POST[$field];

                if (in_array($field, ['pledge_date', 'pledge_end_date'])) {
                    $newValDb = fromThaiDateToYmd($newVal);
                    if ($newValDb === null) $newValDb = $oldPledge[$field];
                } elseif ($field === 'pledge_time_start') {
                    // ตรงนี้จะเก็บค่าเวลาในฐานข้อมูลเลย ไม่มีการแปลงอะไร
                    $newValDb = $newVal;
                } else {
                    $newValDb = $newVal;
                }

                // ถ้าข้อมูลเปลี่ยนจากเดิม
                if ($newValDb != $oldPledge[$field]) {
                    $hasUpdateData = true;
                    $updateFields[] = "$field = :$field";
                    $updateParams[":$field"] = $newValDb;

                    if ($field === 'pledge_date') {
                        $newPledgeDate = $newValDb;
                    }
                    if ($field === 'pledge_period') {
                        $pledgePeriod = (int)$newValDb;
                    }
                }
            }
        }

        // ถ้ามีการเปลี่ยนแปลงข้อมูลจริง ให้ทำการ UPDATE
        if ($hasUpdateData) {
            $updateParams[':pledge_id'] = $pledgeId;
            $sqlUpdate = "UPDATE tbl_pledge SET " . implode(', ', $updateFields) . " WHERE pledge_id = :pledge_id";
            $stmtUpdate = $db->prepare($sqlUpdate);
            $stmtUpdate->execute($updateParams);
        }

        // อัพเดท tbl_interest_round ถ้า pledge_date หรือ pledge_period เปลี่ยน
        if ($newPledgeDate !== $oldPledge['pledge_date'] || $pledgePeriod != $oldPledge['pledge_period']) {
            $stmtInterest = $db->prepare("SELECT * FROM tbl_interest_money WHERE pledge_id = ?");
            $stmtInterest->execute([$pledgeId]);
            $interestMoney = $stmtInterest->fetch(PDO::FETCH_ASSOC);

            if ($interestMoney) {
                $inm_id = $interestMoney['inm_id'];
                $stmtRounds = $db->prepare("SELECT * FROM tbl_interest_round WHERE inm_id = ? ORDER BY inm_round ASC");
                $stmtRounds->execute([$inm_id]);
                $oldRounds = $stmtRounds->fetchAll(PDO::FETCH_ASSOC);

                $currentStart = new DateTime($newPledgeDate);
                $intervalDays = $pledgePeriod;

                $stmtUpdateRound = $db->prepare("UPDATE tbl_interest_round 
                    SET inm_start_date = :start_date, inm_end_date = :end_date
                    WHERE inm_id = :inm_id AND inm_round = :round");

                foreach ($oldRounds as $round) {
                    $start_date_str = $currentStart->format('Y-m-d');
                    $end = clone $currentStart;
                    $end->modify("+$intervalDays days");
                    $end_date_str = $end->format('Y-m-d');

                    $stmtUpdateRound->execute([
                        ':start_date' => $start_date_str,
                        ':end_date' => $end_date_str,
                        ':inm_id' => $inm_id,
                        ':round' => $round['inm_round']
                    ]);

                    $currentStart = $end;
                }
            }
        }

        // โหลดข้อมูลแสดงผล (โค้ดยังเหมือนเดิม)
        $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
        $stmt->execute([$pledgeId]);
        $pledge = $stmt->fetch(PDO::FETCH_ASSOC);

        $pledge['pledge_date'] = toThaiDate($pledge['pledge_date']);
        $pledge['pledge_end_date'] = toThaiDateTime($pledge['pledge_end_date']);

        if (!empty($pledge['pledge_time_start'])) {
            // บังคับให้เป็น HH:mm สำหรับ input type="time"
            $pledge['pledge_time_start'] = substr($pledge['pledge_time_start'], 0, 5);
        }


        $stmtDetail = $db->prepare("
            SELECT pd.*, pr.pro_detail, pr.pro_cost, pr.pro_status
            FROM tbl_pledge_detail pd
            JOIN tbl_product pr ON pr.pro_id = pd.pro_id
            WHERE pd.pledge_id = ?
        ");
        $stmtDetail->execute([$pledgeId]);
        $products = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

        $stmtInterest = $db->prepare("SELECT * FROM tbl_interest_money WHERE pledge_id = ?");
        $stmtInterest->execute([$pledgeId]);
        $interestMoney = $stmtInterest->fetch(PDO::FETCH_ASSOC);

        $interestRounds = [];
        if ($interestMoney) {
            $stmtRounds = $db->prepare("SELECT * FROM tbl_interest_round WHERE inm_id = ?");
            $stmtRounds->execute([$interestMoney['inm_id']]);
            $interestRounds = $stmtRounds->fetchAll(PDO::FETCH_ASSOC);

            foreach ($interestRounds as &$round) {
                $round['inm_start_date'] = toThaiDate($round['inm_start_date']);
                $round['inm_end_date'] = toThaiDate($round['inm_end_date']);
                $round['inm_pay_date'] = toThaiDateTime($round['inm_pay_date']);
            }
            unset($round);
        }

        $db->commit();

        echo json_encode([
            'status' => 'success',
            'message' => $hasUpdateData ? 'อัพเดทข้อมูลเรียบร้อยแล้ว' : 'ดึงข้อมูลสำเร็จ',
            'pledge' => $pledge,
            'products' => $products,
            'interest_money' => $interestMoney,
            'interest_rounds' => $interestRounds,
        ]);
        exit;
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode([
            'status' => 'error',
            'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()
        ]);
        exit;
    }
}

// if (isset($_POST['change_product_status']) && $_POST['change_product_status'] == '1') {
//     $pro_id = $_POST['pro_id'];
//     $new_status = $_POST['new_status']; // ตัวอย่าง: '2'

//     $stmt = $db->prepare("UPDATE tbl_product SET pro_status = :new_status WHERE pro_id = :pro_id");
//     if ($stmt->execute([':new_status' => $new_status, ':pro_id' => $pro_id])) {
//         echo json_encode(['status' => 'success']);
//     } else {
//         echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถเปลี่ยนสถานะสินค้าได้']);
//     }
//     exit;
// }

if (isset($_POST['add_product_in_pledge_id'])) {
    $pledge_id = $_POST['pledge_id'] ?? '';
    $pro_id = $_POST['pro_id'] ?? '';

    if (empty($pledge_id) || empty($pro_id)) {
        echo json_encode(['status' => 'error', 'message' => 'ข้อมูลไม่ครบ']);
        exit;
    }

    // เช็คว่ามี product อยู่ใน tbl_product
    $query = "SELECT pro_id FROM tbl_product WHERE pro_id = :pro_id";
    $stmt = $db->prepare($query);
    if (!$stmt->execute([':pro_id' => $pro_id])) {
        echo json_encode(['status' => 'error', 'message' => 'execute SELECT tbl_product failed']);
        exit;
    }
    if ($stmt->rowCount() === 0) {
        echo json_encode(['status' => 'error', 'message' => 'ไม่พบ Product ID นี้']);
        exit;
    }

    // ตรวจสอบซ้ำใน pledge_detail
    $query2 = "SELECT pledd_id FROM tbl_pledge_detail WHERE pro_id = :pro_id AND pledge_id = :pledge_id";
    $stmt2 = $db->prepare($query2);
    if (!$stmt2->execute([':pro_id' => $pro_id, ':pledge_id' => $pledge_id])) {
        echo json_encode(['status' => 'error', 'message' => 'execute check duplicate failed']);
        exit;
    }
    if ($stmt2->rowCount() > 0) {
        echo json_encode(['status' => 'error', 'message' => 'สินค้านี้อยู่ใน pledge นี้แล้ว']);
        exit;
    }

    // insert
    $query3 = "INSERT INTO tbl_pledge_detail (pro_id, pledge_id) VALUES (:pro_id, :pledge_id)";
    $stmt3 = $db->prepare($query3);
    if (!$stmt3->execute([':pro_id' => $pro_id, ':pledge_id' => $pledge_id])) {
        echo json_encode(['status' => 'error', 'message' => 'execute insert failed']);
        exit;
    }

    echo json_encode(['status' => 'success', 'message' => 'เพิ่มสินค้าเรียบร้อย']);
    exit;
}

if (isset($_POST['delete_product_in_pledge_id']) && $_POST['delete_product_in_pledge_id'] == '1') {
    if (isset($_POST['pledge_id'], $_POST['pro_id'])) {
        $pledge_id = $_POST['pledge_id'];
        $pro_id = $_POST['pro_id'];

        try {
            $sql = "DELETE FROM tbl_pledge_detail WHERE pledge_id = :pledge_id AND pro_id = :pro_id";
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':pledge_id', $pledge_id, PDO::PARAM_INT);
            $stmt->bindParam(':pro_id', $pro_id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                echo json_encode(['status' => 'success', 'message' => 'ลบสินค้าออกจาก pledge เรียบร้อย']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'ไม่พบสินค้านี้ใน pledge ที่เลือก']);
            }
        } catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'ข้อมูลที่ส่งมามีไม่ครบ']);
    }
    exit;
}

// if (isset($_POST['edit_pledge_save']) && isset($_POST['pledge_id'])) {
//     $pledgeId = $_POST['pledge_id'];
//     try {
//         $db->beginTransaction();

//         // โหลดข้อมูลเก่าก่อน
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $oldPledge = $stmt->fetch(PDO::FETCH_ASSOC);
//         if (!$oldPledge) throw new Exception("ไม่พบข้อมูล Pledge ID: $pledgeId");

//         $fieldsToCheck = [
//             'pledge_date', 'pledge_end_date', 'pledge_status',
//             'pledge_period', 'pledge_cost_total_all',
//             'pledge_cost_start', 'pledge_time_start',
//         ];

//         $hasUpdateData = false;
//         $updateFields = [];
//         $updateParams = [];
//         $newPledgeDate = $oldPledge['pledge_date'];
//         $pledgePeriod = $oldPledge['pledge_period'];

//         function fromThaiDateToYmd($thaiDate) {
//             if (empty($thaiDate) || $thaiDate == '-') return null;
//             $months = ['ม.ค.' => 1, 'ก.พ.' => 2, 'มี.ค.' => 3, 'เม.ย.' => 4,
//                        'พ.ค.' => 5, 'มิ.ย.' => 6, 'ก.ค.' => 7, 'ส.ค.' => 8,
//                        'ก.ย.' => 9, 'ต.ค.' => 10, 'พ.ย.' => 11, 'ธ.ค.' => 12];
//             $parts = explode('/', $thaiDate);
//             if (count($parts) !== 3) return null;
//             $day = intval($parts[0]);
//             $monthThai = trim($parts[1]);
//             $yearThai = intval($parts[2]);
//             if (!isset($months[$monthThai])) return null;
//             $month = $months[$monthThai];
//             $year = $yearThai - 543;
//             return sprintf('%04d-%02d-%02d', $year, $month, $day);
//         }

//         foreach ($fieldsToCheck as $field) {
//             if (isset($_POST[$field])) {
//                 $newVal = $_POST[$field];

//                 if (in_array($field, ['pledge_date', 'pledge_end_date'])) {
//                     $newValDb = fromThaiDateToYmd($newVal);
//                     if ($newValDb === null) $newValDb = $oldPledge[$field];
//                 } elseif ($field == 'pledge_time_start') {
//                     $dtParts = explode(' ', $newVal, 2);
//                     $datePart = $dtParts[0] ?? null;
//                     $timePart = $dtParts[1] ?? '00:00:00';
//                     $dateYmd = fromThaiDateToYmd($datePart);
//                     if ($dateYmd === null) $dateYmd = substr($oldPledge[$field], 0, 10);
//                     $newValDb = $dateYmd . ' ' . $timePart;
//                 } else {
//                     $newValDb = $newVal;
//                 }

//                 if ($newValDb != $oldPledge[$field]) {
//                     $hasUpdateData = true;
//                     $updateFields[] = "$field = :$field";
//                     $updateParams[":$field"] = $newValDb;

//                     if ($field === 'pledge_date') {
//                         $newPledgeDate = $newValDb;
//                     }
//                     if ($field === 'pledge_period') {
//                         $pledgePeriod = (int)$newValDb;
//                     }
//                 }
//             }
//         }

//         // คำนวณ pro_cost ใหม่ โดยเลือก pro_status = 1 เท่านั้น
//         $stmt = $db->prepare("SELECT SUM(pr.pro_cost) AS total_cost 
//                               FROM tbl_pledge_detail pd 
//                               JOIN tbl_product pr ON pd.pro_id = pr.pro_id 
//                               WHERE pd.pledge_id = ? AND pr.pro_status = 1");
//         $stmt->execute([$pledgeId]);
//         $result = $stmt->fetch(PDO::FETCH_ASSOC);
//         $totalProCost = $result['total_cost'] ?? 0;

//         if ($totalProCost <= 0) $totalProCost = 0;

//         $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//         $updateParams[':pledge_cost_start'] = $totalProCost;

//         if ($hasUpdateData) {
//             $updateParams[':pledge_id'] = $pledgeId;
//             $sqlUpdate = "UPDATE tbl_pledge SET " . implode(', ', $updateFields) . " WHERE pledge_id = :pledge_id";
//             $stmtUpdate = $db->prepare($sqlUpdate);
//             $stmtUpdate->execute($updateParams);
//         }

//         // เริ่มคำนวณดอกเบี้ยใหม่ (อัปเดต inm_total)
//         $stmtInm = $db->prepare("SELECT inm_id FROM tbl_interest_money WHERE pledge_id = :pledge_id");
//         $stmtInm->execute([':pledge_id' => $pledgeId]);
//         $interestMoney = $stmtInm->fetch(PDO::FETCH_ASSOC);

//         if ($interestMoney) {
//             $inm_id = $interestMoney['inm_id'];
//             $inmTotal = $totalProCost * 0.08;

//             $stmtUpdateRounds = $db->prepare("
//                 UPDATE tbl_interest_round 
//                 SET inm_total = :inm_total 
//                 WHERE inm_id = :inm_id
//             ");
//             $stmtUpdateRounds->execute([
//                 ':inm_total' => $inmTotal,
//                 ':inm_id' => $inm_id
//             ]);
//         }

//         // อัปเดตสถานะสินค้า
//         if (isset($_POST['change_product_status']) && $_POST['change_product_status'] == '1') {
//             $pro_id = $_POST['pro_id'];
//             $new_status = $_POST['new_status'];

//             $stmt = $db->prepare("UPDATE tbl_product SET pro_status = :new_status WHERE pro_id = :pro_id");
//             if ($stmt->execute([':new_status' => $new_status, ':pro_id' => $pro_id])) {
//                 echo json_encode(['status' => 'success']);
//             } else {
//                 echo json_encode(['status' => 'error', 'message' => 'ไม่สามารถเปลี่ยนสถานะสินค้าได้']);
//             }
//         }

//         $db->commit();

//         // โหลดข้อมูลใหม่เพื่อส่งกลับ
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $pledge = $stmt->fetch(PDO::FETCH_ASSOC);

//         function toThaiDate($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             return "$day/$month/$year";
//         }

//         function toThaiDateTime($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             $time = $dt->format('H:i');
//             return "$day/$month/$year $time";
//         }

//         echo json_encode([
//             'status' => 'success',
//             'pledge' => $pledge,
//             'pledge_date' => toThaiDate($pledge['pledge_date']),
//             'pledge_end_date' => toThaiDate($pledge['pledge_end_date']),
//             'pledge_time_start' => toThaiDateTime($pledge['pledge_time_start']),
//         ]);
//     } catch (Exception $e) {
//         $db->rollBack();
//         echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
//     }
// }

// if (isset($_POST['edit_pledge_save']) && isset($_POST['pledge_id'])) {
//     $pledgeId = $_POST['pledge_id'];
//     try {
//         $db->beginTransaction();

//         // โหลดข้อมูลเก่าก่อน
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $oldPledge = $stmt->fetch(PDO::FETCH_ASSOC);
//         if (!$oldPledge) throw new Exception("ไม่พบข้อมูล Pledge ID: $pledgeId");

//         // เปรียบเทียบและเตรียมข้อมูลที่จะอัปเดต
//         $fieldsToCheck = [
//             'pledge_date',
//             'pledge_end_date',
//             'pledge_status',
//             'pledge_period',
//             'pledge_cost_total_all',
//             'pledge_cost_start',
//             'pledge_time_start',
//         ];

//         $hasUpdateData = false;
//         $pledgeCostStartChanged = false;
//         $updateFields = [];
//         $updateParams = [];
//         $newPledgeDate = $oldPledge['pledge_date'];
//         $pledgePeriod = $oldPledge['pledge_period'];
//         $newProStatus = isset($_POST['pledge_status']) ? $_POST['pledge_status'] : $oldPledge['pledge_status'];

//         // แปลงวันที่ ถ้าส่งมา
//         function fromThaiDateToYmd($thaiDate) {
//             if (empty($thaiDate) || $thaiDate == '-') return null;
//             $months = [
//                 'ม.ค.' => 1, 'ก.พ.' => 2, 'มี.ค.' => 3, 'เม.ย.' => 4,
//                 'พ.ค.' => 5, 'มิ.ย.' => 6, 'ก.ค.' => 7, 'ส.ค.' => 8,
//                 'ก.ย.' => 9, 'ต.ค.' => 10, 'พ.ย.' => 11, 'ธ.ค.' => 12
//             ];
//             $parts = explode('/', $thaiDate);
//             if (count($parts) !== 3) return null;
//             $day = intval($parts[0]);
//             $monthThai = trim($parts[1]);
//             $yearThai = intval($parts[2]);
//             if (!isset($months[$monthThai])) return null;
//             $month = $months[$monthThai];
//             $year = $yearThai - 543;
//             return sprintf('%04d-%02d-%02d', $year, $month, $day);
//         }

//         foreach ($fieldsToCheck as $field) {
//             if (isset($_POST[$field])) {
//                 $newVal = $_POST[$field];

//                 if (in_array($field, ['pledge_date', 'pledge_end_date'])) {
//                     $newValDb = fromThaiDateToYmd($newVal);
//                     if ($newValDb === null) $newValDb = $oldPledge[$field];
//                 } elseif ($field == 'pledge_time_start') {
//                     $dtParts = explode(' ', $newVal, 2);
//                     $datePart = $dtParts[0] ?? null;
//                     $timePart = $dtParts[1] ?? '00:00:00';
//                     $dateYmd = fromThaiDateToYmd($datePart);
//                     if ($dateYmd === null) $dateYmd = substr($oldPledge[$field], 0, 10);
//                     $newValDb = $dateYmd . ' ' . $timePart;
//                 } else {
//                     $newValDb = $newVal;
//                 }

//                 if ($newValDb != $oldPledge[$field]) {
//                     $hasUpdateData = true;
//                     $updateFields[] = "$field = :$field";
//                     $updateParams[":$field"] = $newValDb;

//                     if ($field === 'pledge_date') {
//                         $newPledgeDate = $newValDb;
//                     }
//                     if ($field === 'pledge_period') {
//                         $pledgePeriod = (int)$newValDb;
//                     }
//                     if ($field === 'pledge_cost_start') {
//                         $pledgeCostStartChanged = true;
//                     }
//                 }
//             }
//         }

//         // *** อัปเดตสถานะสินค้า (ถ้ามีการส่งสถานะสินค้าใหม่) ก่อนคำนวณ pledge_cost_start ***
//         // สมมติรับ array JSON ชื่อ product_status_updates => {"pro_id1": "new_status1", "pro_id2": "new_status2"}
//         if (isset($_POST['product_status_updates']) && !empty($_POST['product_status_updates'])) {
//             $productStatusUpdates = json_decode($_POST['product_status_updates'], true);
//             if (is_array($productStatusUpdates)) {
//                 $stmtUpdateProduct = $db->prepare("UPDATE tbl_product SET pro_status = :pro_status WHERE pro_id = :pro_id");
//                 foreach ($productStatusUpdates as $pro_id => $new_status) {
//                     $stmtUpdateProduct->execute([
//                         ':pro_status' => $new_status,
//                         ':pro_id' => $pro_id
//                     ]);
//                 }
//             }
//         }

//         // คำนวณ pro_cost ใหม่ โดยเลือก pro_status = 1 เท่านั้น
//         $stmt = $db->prepare("SELECT SUM(pr.pro_cost) AS total_cost 
//                               FROM tbl_pledge_detail pd 
//                               JOIN tbl_product pr ON pd.pro_id = pr.pro_id 
//                               WHERE pd.pledge_id = ? AND pr.pro_status = 1");
//         $stmt->execute([$pledgeId]);
//         $result = $stmt->fetch(PDO::FETCH_ASSOC);

//         $totalProCost = $result['total_cost'] ?? 0;

//         // ถ้าไม่มีผลิตภัณฑ์ที่มี pro_status = 1, เราต้องทำให้ pledge_cost_start เป็น 0
//         if ($totalProCost <= 0) {
//             $totalProCost = 0;
//         }

//         // อัปเดต pledge_cost_start ด้วยค่า total_pro_cost ที่คำนวณได้
//         if ($totalProCost >= 0) {
//             if (!$pledgeCostStartChanged) {
//                 // ถ้าไม่ได้เปลี่ยน pledge_cost_start จาก $_POST แต่ค่าใหม่ไม่ตรงกับฐานข้อมูล ให้อัปเดต
//                 if ($totalProCost != $oldPledge['pledge_cost_start']) {
//                     $pledgeCostStartChanged = true;
//                     $hasUpdateData = true;
//                     $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//                     $updateParams[':pledge_cost_start'] = $totalProCost;
//                 }
//             } else {
//                 // ถ้าเปลี่ยนแล้ว ให้ใช้ค่าที่ส่งมาใน $_POST (อยู่แล้ว)
//                 $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//                 $updateParams[':pledge_cost_start'] = $_POST['pledge_cost_start'];
//             }
//         }

//         // ถ้ามีการเปลี่ยนแปลงข้อมูล
//         if ($hasUpdateData) {
//             $updateParams[':pledge_id'] = $pledgeId;
//             $sqlUpdate = "UPDATE tbl_pledge SET " . implode(', ', $updateFields) . " WHERE pledge_id = :pledge_id";
//             $stmtUpdate = $db->prepare($sqlUpdate);
//             $stmtUpdate->execute($updateParams);
//         }

//         // อัปเดต inm_total เฉพาะเมื่อ pledge_cost_start ถูกเปลี่ยนแปลง
//         if ($pledgeCostStartChanged) {
//             // คำนวณ inm_total โดยการคูณ 8%
//             $inmTotal = $totalProCost * 0.08;

//             // ดึงข้อมูล tbl_interest_money โดย pledge_id
//             $stmt3 = $db->prepare("SELECT * FROM tbl_interest_money WHERE pledge_id = :pledge_id");
//             $stmt3->execute([':pledge_id' => $pledgeId]);
//             $interestMoney = $stmt3->fetch(PDO::FETCH_ASSOC);

//             if ($interestMoney) {
//                 $inm_id = $interestMoney['inm_id'];

//                 // อัปเดต tbl_interest_round ทุกแถวที่มี inm_id เดียวกัน
//                 $stmt4 = $db->prepare("UPDATE tbl_interest_round SET inm_total = :inm_total WHERE inm_id = :inm_id");
//                 $stmt4->execute([
//                     ':inm_total' => $inmTotal,
//                     ':inm_id' => $inm_id
//                 ]);
//             }
//         }

//         $db->commit();

//         // โหลดข้อมูลอัปเดตใหม่เพื่อส่งกลับ
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $pledge = $stmt->fetch(PDO::FETCH_ASSOC);

//         // ฟอร์แมตวันที่เหมือนตอนโหลดข้อมูล
//         function toThaiDate($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             return "$day/$month/$year";
//         }

//         function toThaiDateTime($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             $time = $dt->format('H:i');
//             return "$day/$month/$year $time";
//         }

//         // ส่งกลับผลลัพธ์ที่อัปเดตแล้ว
//         echo json_encode([
//             'status' => 'success',
//             'pledge' => $pledge,
//             'pledge_date' => toThaiDate($pledge['pledge_date']),
//             'pledge_end_date' => toThaiDate($pledge['pledge_end_date']),
//             'pledge_time_start' => toThaiDateTime($pledge['pledge_time_start']),
//         ]);
//     } catch (Exception $e) {
//         $db->rollBack();
//         echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
//     }
// }

//ข้างบนใช้ได้ ข้างล่างลองเทส

// if (isset($_POST['edit_pledge_save']) && isset($_POST['pledge_id'])) {
//     $pledgeId = $_POST['pledge_id'];
//     try {
//         $db->beginTransaction();

//         // โหลดข้อมูลเก่าก่อน
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $oldPledge = $stmt->fetch(PDO::FETCH_ASSOC);
//         if (!$oldPledge) throw new Exception("ไม่พบข้อมูล Pledge ID: $pledgeId");

//         // เปรียบเทียบและเตรียมข้อมูลที่จะอัปเดต
//         $fieldsToCheck = [
//             'pledge_date',
//             'pledge_end_date',
//             'pledge_status',
//             'pledge_period',
//             'pledge_cost_total_all',
//             'pledge_cost_start',
//             'pledge_time_start',
//         ];

//         $hasUpdateData = false;
//         $pledgeCostStartChanged = false;
//         $updateFields = [];
//         $updateParams = [];
//         $newPledgeDate = $oldPledge['pledge_date'];
//         $pledgePeriod = $oldPledge['pledge_period'];
//         $newProStatus = isset($_POST['pledge_status']) ? $_POST['pledge_status'] : $oldPledge['pledge_status'];

//         // แปลงวันที่ ถ้าส่งมา
//         function fromThaiDateToYmd($thaiDate) {
//             if (empty($thaiDate) || $thaiDate == '-') return null;
//             $months = [
//                 'ม.ค.' => 1, 'ก.พ.' => 2, 'มี.ค.' => 3, 'เม.ย.' => 4,
//                 'พ.ค.' => 5, 'มิ.ย.' => 6, 'ก.ค.' => 7, 'ส.ค.' => 8,
//                 'ก.ย.' => 9, 'ต.ค.' => 10, 'พ.ย.' => 11, 'ธ.ค.' => 12
//             ];
//             $parts = explode('/', $thaiDate);
//             if (count($parts) !== 3) return null;
//             $day = intval($parts[0]);
//             $monthThai = trim($parts[1]);
//             $yearThai = intval($parts[2]);
//             if (!isset($months[$monthThai])) return null;
//             $month = $months[$monthThai];
//             $year = $yearThai - 543;
//             return sprintf('%04d-%02d-%02d', $year, $month, $day);
//         }

//         foreach ($fieldsToCheck as $field) {
//             if (isset($_POST[$field])) {
//                 $newVal = $_POST[$field];

//                 if (in_array($field, ['pledge_date', 'pledge_end_date'])) {
//                     $newValDb = fromThaiDateToYmd($newVal);
//                     if ($newValDb === null) $newValDb = $oldPledge[$field];
//                 } elseif ($field == 'pledge_time_start') {
//                     $dtParts = explode(' ', $newVal, 2);
//                     $datePart = $dtParts[0] ?? null;
//                     $timePart = $dtParts[1] ?? '00:00:00';
//                     $dateYmd = fromThaiDateToYmd($datePart);
//                     if ($dateYmd === null) $dateYmd = substr($oldPledge[$field], 0, 10);
//                     $newValDb = $dateYmd . ' ' . $timePart;
//                 } else {
//                     $newValDb = $newVal;
//                 }

//                 if ($newValDb != $oldPledge[$field]) {
//                     $hasUpdateData = true;
//                     $updateFields[] = "$field = :$field";
//                     $updateParams[":$field"] = $newValDb;

//                     if ($field === 'pledge_date') {
//                         $newPledgeDate = $newValDb;
//                     }
//                     if ($field === 'pledge_period') {
//                         $pledgePeriod = (int)$newValDb;
//                     }
//                     if ($field === 'pledge_cost_start') {
//                         $pledgeCostStartChanged = true;
//                     }
//                 }
//             }
//         }

//         // *** อัปเดตสถานะสินค้า (ถ้ามีการส่งสถานะสินค้าใหม่) ก่อนคำนวณ pledge_cost_start ***
//         if (isset($_POST['product_status_updates']) && !empty($_POST['product_status_updates'])) {
//             $productStatusUpdates = json_decode($_POST['product_status_updates'], true);
//             if (is_array($productStatusUpdates)) {
//                 $stmtUpdateProduct = $db->prepare("UPDATE tbl_product SET pro_status = :pro_status WHERE pro_id = :pro_id");
//                 foreach ($productStatusUpdates as $pro_id => $new_status) {
//                     $stmtUpdateProduct->execute([
//                         ':pro_status' => $new_status,
//                         ':pro_id' => $pro_id
//                     ]);
//                 }
//             }
//         }

//         // คำนวณ pro_cost ใหม่ โดยเลือก pro_status = 1 เท่านั้น
//         $stmt = $db->prepare("SELECT SUM(pr.pro_cost) AS total_cost 
//                               FROM tbl_pledge_detail pd 
//                               JOIN tbl_product pr ON pd.pro_id = pr.pro_id 
//                               WHERE pd.pledge_id = ? AND pr.pro_status = 1");
//         $stmt->execute([$pledgeId]);
//         $result = $stmt->fetch(PDO::FETCH_ASSOC);

//         $totalProCost = $result['total_cost'] ?? 0;

//         // ถ้าไม่มีผลิตภัณฑ์ที่มี pro_status = 1, ให้ pledge_cost_start เป็น 0
//         if ($totalProCost <= 0) {
//             $totalProCost = 0;
//         }

//         // อัปเดต pledge_cost_start ด้วยค่า total_pro_cost ที่คำนวณได้
//         if ($totalProCost >= 0) {
//             if (!$pledgeCostStartChanged) {
//                 // ถ้าไม่ได้เปลี่ยน pledge_cost_start จาก $_POST แต่ค่าใหม่ไม่ตรงกับฐานข้อมูล ให้อัปเดต
//                 if ($totalProCost != $oldPledge['pledge_cost_start']) {
//                     $pledgeCostStartChanged = true;
//                     $hasUpdateData = true;
//                     $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//                     $updateParams[':pledge_cost_start'] = $totalProCost;
//                 }
//             } else {
//                 // ถ้าเปลี่ยนแล้ว ให้ใช้ค่าที่ส่งมาใน $_POST (อยู่แล้ว)
//                 $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//                 $updateParams[':pledge_cost_start'] = $_POST['pledge_cost_start'];
//             }
//         }

//         // --- เพิ่มการเช็ค pledge_cost_start เพื่อกำหนด pledge_period ---
//         if ($pledgeCostStartChanged) {
//             // ใช้ค่าใหม่ที่อัปเดตแล้ว ถ้าเปลี่ยนจาก $_POST ใช้ค่านั้น ถ้าไม่ใช้ค่า $totalProCost
//             $newPledgeCostStart = $updateParams[':pledge_cost_start'];

//             if ($newPledgeCostStart == 0) {
//                 $newPeriod = 0;
//             } elseif ($newPledgeCostStart < 1000) {
//                 $newPeriod = 7;
//             } else {
//                 $newPeriod = 15;
//             }

//             // ถ้า period ใหม่ไม่เท่ากับค่าเก่าในฐานข้อมูล ให้ update
//             if ($newPeriod != $oldPledge['pledge_period']) {
//                 $pledgePeriod = $newPeriod;
//                 $hasUpdateData = true;

//                 // ถ้า updateFields ยังไม่มี pledge_period ให้เพิ่มเข้าไป
//                 $foundPeriodField = false;
//                 foreach ($updateFields as $uf) {
//                     if (strpos($uf, 'pledge_period') !== false) {
//                         $foundPeriodField = true;
//                         break;
//                     }
//                 }
//                 if (!$foundPeriodField) {
//                     $updateFields[] = "pledge_period = :pledge_period";
//                     $updateParams[':pledge_period'] = $newPeriod;
//                 }
//             }
//         }

//         // ถ้ามีการเปลี่ยนแปลงข้อมูล
//         if ($hasUpdateData) {
//             $updateParams[':pledge_id'] = $pledgeId;
//             $sqlUpdate = "UPDATE tbl_pledge SET " . implode(', ', $updateFields) . " WHERE pledge_id = :pledge_id";
//             $stmtUpdate = $db->prepare($sqlUpdate);
//             $stmtUpdate->execute($updateParams);
//         }

//         // อัปเดต inm_total เฉพาะเมื่อ pledge_cost_start ถูกเปลี่ยนแปลง
//         if ($pledgeCostStartChanged) {
//             // คำนวณ inm_total โดยการคูณ 8%
//             $inmTotal = $updateParams[':pledge_cost_start'] * 0.08;

//             // ดึงข้อมูล tbl_interest_money โดย pledge_id
//             $stmt3 = $db->prepare("SELECT * FROM tbl_interest_money WHERE pledge_id = :pledge_id");
//             $stmt3->execute([':pledge_id' => $pledgeId]);
//             $interestMoney = $stmt3->fetch(PDO::FETCH_ASSOC);

//             if ($interestMoney) {
//                 $inm_id = $interestMoney['inm_id'];

//                 // อัปเดต tbl_interest_round ทุกแถวที่มี inm_id เดียวกัน
//                 $stmt4 = $db->prepare("UPDATE tbl_interest_round SET inm_total = :inm_total WHERE inm_id = :inm_id");
//                 $stmt4->execute([
//                     ':inm_total' => $inmTotal,
//                     ':inm_id' => $inm_id
//                 ]);
//             }
//         }

//         $db->commit();

//         // โหลดข้อมูลอัปเดตใหม่เพื่อส่งกลับ
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $pledge = $stmt->fetch(PDO::FETCH_ASSOC);

//         // ฟอร์แมตวันที่เหมือนตอนโหลดข้อมูล
//         function toThaiDate($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             return "$day/$month/$year";
//         }

//         function toThaiDateTime($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             $time = $dt->format('H:i');
//             return "$day/$month/$year $time";
//         }

//         // ส่งกลับผลลัพธ์ที่อัปเดตแล้ว
//         echo json_encode([
//             'status' => 'success',
//             'pledge' => $pledge,
//             'pledge_date' => toThaiDate($pledge['pledge_date']),
//             'pledge_end_date' => toThaiDate($pledge['pledge_end_date']),
//             'pledge_time_start' => toThaiDateTime($pledge['pledge_time_start']),
//         ]);
//     } catch (Exception $e) {
//         $db->rollBack();
//         echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
//     }
// }

//ข้างบนนี้ก็ใช้ได้ แต่ข้างล่างลองเทสเหมือนกัน

// if (isset($_POST['edit_pledge_save']) && isset($_POST['pledge_id'])) {
//     $pledgeId = $_POST['pledge_id'];
//     try {
//         $db->beginTransaction();

//         // โหลดข้อมูลเก่าก่อน
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $oldPledge = $stmt->fetch(PDO::FETCH_ASSOC);
//         if (!$oldPledge) throw new Exception("ไม่พบข้อมูล Pledge ID: $pledgeId");

//         // ฟังก์ชันแปลงวันที่จากรูปแบบไทยเป็น Y-m-d
//         function fromThaiDateToYmd($thaiDate) {
//             if (empty($thaiDate) || $thaiDate == '-') return null;
//             $months = [
//                 'ม.ค.' => 1, 'ก.พ.' => 2, 'มี.ค.' => 3, 'เม.ย.' => 4,
//                 'พ.ค.' => 5, 'มิ.ย.' => 6, 'ก.ค.' => 7, 'ส.ค.' => 8,
//                 'ก.ย.' => 9, 'ต.ค.' => 10, 'พ.ย.' => 11, 'ธ.ค.' => 12
//             ];
//             $parts = explode('/', $thaiDate);
//             if (count($parts) !== 3) return null;
//             $day = intval($parts[0]);
//             $monthThai = trim($parts[1]);
//             $yearThai = intval($parts[2]);
//             if (!isset($months[$monthThai])) return null;
//             $month = $months[$monthThai];
//             $year = $yearThai - 543;
//             return sprintf('%04d-%02d-%02d', $year, $month, $day);
//         }

//         // ฟังก์ชันแปลงวันที่ Y-m-d เป็นรูปแบบไทย
//         function toThaiDate($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             return "$day/$month/$year";
//         }

//         // ฟังก์ชันแปลงวันที่+เวลา Y-m-d H:i:s เป็นรูปแบบไทย
//         function toThaiDateTime($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             $time = $dt->format('H:i');
//             return "$day/$month/$year $time";
//         }

//         // รายการฟิลด์ที่ต้องตรวจสอบการเปลี่ยนแปลง
//         $fieldsToCheck = [
//             'pledge_date',
//             'pledge_end_date',
//             'pledge_status',
//             'pledge_period',
//             'pledge_cost_total_all',
//             'pledge_cost_start',
//             'pledge_time_start',
//         ];

//         $hasUpdateData = false;
//         $pledgeCostStartChanged = false;
//         $updateFields = [];
//         $updateParams = [];
//         $pledgePeriod = $oldPledge['pledge_period'];

//         foreach ($fieldsToCheck as $field) {
//             if (isset($_POST[$field])) {
//                 $newVal = $_POST[$field];

//                 if (in_array($field, ['pledge_date', 'pledge_end_date'])) {
//                     $newValDb = fromThaiDateToYmd($newVal);
//                     if ($newValDb === null) $newValDb = $oldPledge[$field];
//                 } elseif ($field == 'pledge_time_start') {
//                     $dtParts = explode(' ', $newVal, 2);
//                     $datePart = $dtParts[0] ?? null;
//                     $timePart = $dtParts[1] ?? '00:00:00';
//                     $dateYmd = fromThaiDateToYmd($datePart);
//                     if ($dateYmd === null) $dateYmd = substr($oldPledge[$field], 0, 10);
//                     $newValDb = $dateYmd . ' ' . $timePart;
//                 } else {
//                     $newValDb = $newVal;
//                 }

//                 if ($newValDb != $oldPledge[$field]) {
//                     $hasUpdateData = true;
//                     $updateFields[] = "$field = :$field";
//                     $updateParams[":$field"] = $newValDb;

//                     if ($field === 'pledge_period') {
//                         $pledgePeriod = (int)$newValDb;
//                     }
//                     if ($field === 'pledge_cost_start') {
//                         $pledgeCostStartChanged = true;
//                     }
//                 }
//             }
//         }

//         // อัปเดตสถานะสินค้า (ถ้ามี)
//         if (isset($_POST['product_status_updates']) && !empty($_POST['product_status_updates'])) {
//             $productStatusUpdates = json_decode($_POST['product_status_updates'], true);
//             if (is_array($productStatusUpdates)) {
//                 $stmtUpdateProduct = $db->prepare("UPDATE tbl_product SET pro_status = :pro_status WHERE pro_id = :pro_id");
//                 foreach ($productStatusUpdates as $pro_id => $new_status) {
//                     $stmtUpdateProduct->execute([
//                         ':pro_status' => $new_status,
//                         ':pro_id' => $pro_id
//                     ]);
//                 }
//             }
//         }

//         // คำนวณ pledge_cost_start ใหม่จาก pro_cost ที่ pro_status=1
//         $stmt = $db->prepare("SELECT SUM(pr.pro_cost) AS total_cost 
//                               FROM tbl_pledge_detail pd 
//                               JOIN tbl_product pr ON pd.pro_id = pr.pro_id 
//                               WHERE pd.pledge_id = ? AND pr.pro_status = 1");
//         $stmt->execute([$pledgeId]);
//         $result = $stmt->fetch(PDO::FETCH_ASSOC);

//         $totalProCost = $result['total_cost'] ?? 0;
//         if ($totalProCost <= 0) $totalProCost = 0;

//         // ตรวจสอบการเปลี่ยนแปลง pledge_cost_start ถ้ายังไม่ได้เปลี่ยนแปลงจาก $_POST
//         if (!$pledgeCostStartChanged && $totalProCost != $oldPledge['pledge_cost_start']) {
//             $pledgeCostStartChanged = true;
//             $hasUpdateData = true;
//             $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//             $updateParams[':pledge_cost_start'] = $totalProCost;
//         } elseif ($pledgeCostStartChanged) {
//             // ถ้าเปลี่ยนแล้ว ให้ใช้ค่าใน $_POST
//             $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//             $updateParams[':pledge_cost_start'] = $_POST['pledge_cost_start'];
//         }

//         // กำหนด pledge_period ตาม pledge_cost_start ที่อัปเดต
//         if ($pledgeCostStartChanged) {
//             $newPledgeCostStart = $updateParams[':pledge_cost_start'];
//             if ($newPledgeCostStart == 0) {
//                 $newPeriod = 0;
//             } elseif ($newPledgeCostStart < 1000) {
//                 $newPeriod = 7;
//             } else {
//                 $newPeriod = 15;
//             }

//             if ($newPeriod != $oldPledge['pledge_period']) {
//                 $pledgePeriod = $newPeriod;
//                 $hasUpdateData = true;

//                 // เพิ่มใน updateFields ถ้ายังไม่มี pledge_period
//                 $foundPeriodField = false;
//                 foreach ($updateFields as $uf) {
//                     if (strpos($uf, 'pledge_period') !== false) {
//                         $foundPeriodField = true;
//                         break;
//                     }
//                 }
//                 if (!$foundPeriodField) {
//                     $updateFields[] = "pledge_period = :pledge_period";
//                     $updateParams[':pledge_period'] = $newPeriod;
//                 }
//             }
//         }

//         // ถ้ามีการเปลี่ยนแปลงข้อมูล pledge
//         if ($hasUpdateData) {
//             $updateParams[':pledge_id'] = $pledgeId;
//             $sqlUpdate = "UPDATE tbl_pledge SET " . implode(', ', $updateFields) . " WHERE pledge_id = :pledge_id";
//             $stmtUpdate = $db->prepare($sqlUpdate);
//             $stmtUpdate->execute($updateParams);
//         }

//         // อัปเดต inm_total และอัปเดตวันที่ใน tbl_interest_round ถ้า pledge_cost_start เปลี่ยน และ pledge_period > 0
//         if ($pledgeCostStartChanged) {
//             // คำนวณ inm_total
//             $inmTotal = $updateParams[':pledge_cost_start'] * 0.08;

//             // ดึงข้อมูล tbl_interest_money
//             $stmt3 = $db->prepare("SELECT * FROM tbl_interest_money WHERE pledge_id = :pledge_id");
//             $stmt3->execute([':pledge_id' => $pledgeId]);
//             $interestMoney = $stmt3->fetch(PDO::FETCH_ASSOC);

//             if ($interestMoney) {
//                 $inm_id = $interestMoney['inm_id'];

//                 // อัปเดต inm_total ใน tbl_interest_round ทุกแถว
//                 $stmt4 = $db->prepare("UPDATE tbl_interest_round SET inm_total = :inm_total WHERE inm_id = :inm_id");
//                 $stmt4->execute([
//                     ':inm_total' => $inmTotal,
//                     ':inm_id' => $inm_id
//                 ]);

//                 // อัปเดตวันที่รอบดอกเบี้ย (10 รอบ) ตาม pledge_period และ pledge_date
//                 if ($pledgePeriod > 0) {
//                     // ดึงข้อมูลรอบดอกเบี้ยทั้ง 10 รอบ
//                     $stmtRounds = $db->prepare("SELECT * FROM tbl_interest_round WHERE inm_id = :inm_id ORDER BY inm_round ASC LIMIT 10");
//                     $stmtRounds->execute([':inm_id' => $inm_id]);
//                     $interestRounds = $stmtRounds->fetchAll(PDO::FETCH_ASSOC);

//                     if ($interestRounds) {
//                         $newDate = new DateTime($oldPledge['pledge_date']);
//                         $stmtUpdateRound = $db->prepare("UPDATE tbl_interest_round SET inm_start_date = :inm_start_date WHERE inm_auto_id = :inm_auto_id");

//                         foreach ($interestRounds as $index => $round) {
//                             if ($index == 0) {
//                                 // รอบแรกใช้วันที่ pledge_date เดิม
//                                 $dateToSet = $newDate->format('Y-m-d');
//                             } else {
//                                 // รอบถัดไปเพิ่มวันตาม pledge_period
//                                 $newDate->modify("+{$pledgePeriod} days");
//                                 $dateToSet = $newDate->format('Y-m-d');
//                             }
//                             $stmtUpdateRound->execute([
//                                 ':inm_start_date' => $dateToSet,
//                                 ':inm_auto_id' => $round['inm_auto_id'],
//                             ]);
//                         }
//                     }
//                 }
//             }
//         }

//         $db->commit();

//         // โหลดข้อมูลอัปเดตใหม่เพื่อส่งกลับ
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $pledge = $stmt->fetch(PDO::FETCH_ASSOC);

//         // ส่งกลับผลลัพธ์ JSON
//         echo json_encode([
//             'status' => 'success',
//             'pledge' => $pledge,
//             'pledge_date' => toThaiDate($pledge['pledge_date']),
//             'pledge_end_date' => toThaiDate($pledge['pledge_end_date']),
//             'pledge_time_start' => toThaiDateTime($pledge['pledge_time_start']),
//         ]);
//     } catch (Exception $e) {
//         $db->rollBack();
//         echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
//     }
// }

//กันไว้ดีกว่าแก้ครับ55555

// if (isset($_POST['edit_pledge_save']) && isset($_POST['pledge_id'])) {
//     $pledgeId = $_POST['pledge_id'];
//     try {
//         $db->beginTransaction();

//         // ดึงข้อมูล pledge เดิม
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $oldPledge = $stmt->fetch(PDO::FETCH_ASSOC);
//         if (!$oldPledge) throw new Exception("ไม่พบข้อมูล Pledge ID: $pledgeId");

//         // ฟังก์ชันช่วยแปลงวันที่
//         function fromThaiDateToYmd($thaiDate) {
//             if (empty($thaiDate) || $thaiDate == '-') return null;
//             $months = [
//                 'ม.ค.' => 1, 'ก.พ.' => 2, 'มี.ค.' => 3, 'เม.ย.' => 4,
//                 'พ.ค.' => 5, 'มิ.ย.' => 6, 'ก.ค.' => 7, 'ส.ค.' => 8,
//                 'ก.ย.' => 9, 'ต.ค.' => 10, 'พ.ย.' => 11, 'ธ.ค.' => 12
//             ];
//             $parts = explode('/', $thaiDate);
//             if (count($parts) !== 3) return null;
//             $day = intval($parts[0]);
//             $month = $months[trim($parts[1])] ?? 0;
//             $year = intval($parts[2]) - 543;
//             return sprintf('%04d-%02d-%02d', $year, $month, $day);
//         }

//         function toThaiDate($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             return "$day/$month/$year";
//         }

//         function toThaiDateTime($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             $time = $dt->format('H:i');
//             return "$day/$month/$year $time";
//         }

//         $fieldsToCheck = [
//             'pledge_date', 'pledge_end_date', 'pledge_status',
//             'pledge_period', 'pledge_cost_total_all',
//             'pledge_cost_start', 'pledge_time_start',
//         ];

//         $hasUpdateData = false;
//         $pledgeCostStartChanged = false;
//         $updateFields = [];
//         $updateParams = [];
//         $pledgePeriod = $oldPledge['pledge_period'];

//         foreach ($fieldsToCheck as $field) {
//             if (isset($_POST[$field])) {
//                 $newVal = $_POST[$field];

//                 if (in_array($field, ['pledge_date', 'pledge_end_date'])) {
//                     $newValDb = fromThaiDateToYmd($newVal) ?? $oldPledge[$field];
//                 } elseif ($field == 'pledge_time_start') {
//                     $dtParts = explode(' ', $newVal, 2);
//                     $datePart = fromThaiDateToYmd($dtParts[0] ?? '') ?? substr($oldPledge[$field], 0, 10);
//                     $timePart = isset($dtParts[1]) ? $dtParts[1] : substr($oldPledge[$field], 11, 8);  // ใช้เวลาเดิมจากฐานข้อมูล
//                     $newValDb = "$datePart $timePart";
//                 } else {
//                     $newValDb = $newVal;
//                 }

//                 if ($newValDb != $oldPledge[$field]) {
//                     $hasUpdateData = true;
//                     $updateFields[] = "$field = :$field";
//                     $updateParams[":$field"] = $newValDb;

//                     if ($field === 'pledge_period') $pledgePeriod = (int)$newValDb;
//                     if ($field === 'pledge_cost_start') $pledgeCostStartChanged = true;
//                 }
//             }
//         }

//         // อัปเดตสถานะสินค้า
//         if (!empty($_POST['product_status_updates'])) {
//             $productStatusUpdates = json_decode($_POST['product_status_updates'], true);
//             if (is_array($productStatusUpdates)) {
//                 $stmtUpdateProduct = $db->prepare("UPDATE tbl_product SET pro_status = :pro_status WHERE pro_id = :pro_id");
//                 foreach ($productStatusUpdates as $pro_id => $new_status) {
//                     $stmtUpdateProduct->execute([':pro_status' => $new_status, ':pro_id' => $pro_id]);
//                 }
//             }
//         }

//         // คำนวณ pledge_cost_start ใหม่
//         $stmt = $db->prepare("SELECT SUM(pr.pro_cost) AS total_cost 
//             FROM tbl_pledge_detail pd 
//             JOIN tbl_product pr ON pd.pro_id = pr.pro_id 
//             WHERE pd.pledge_id = ? AND pr.pro_status = 1");
//         $stmt->execute([$pledgeId]);
//         $totalProCost = $stmt->fetchColumn() ?? 0;

//         if (!$pledgeCostStartChanged && $totalProCost != $oldPledge['pledge_cost_start']) {
//             $pledgeCostStartChanged = true;
//             $hasUpdateData = true;
//             $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//             $updateParams[':pledge_cost_start'] = $totalProCost;
//         } elseif ($pledgeCostStartChanged) {
//             $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//             $updateParams[':pledge_cost_start'] = $_POST['pledge_cost_start'];
//         }

//         // ปรับ pledge_period ตาม pledge_cost_start
//         if ($pledgeCostStartChanged) {
//             $newPledgeCostStart = $updateParams[':pledge_cost_start'];
//             $newPeriod = $newPledgeCostStart == 0 ? 0 : ($newPledgeCostStart < 1000 ? 7 : 15);

//             if ($newPeriod != $oldPledge['pledge_period']) {
//                 $pledgePeriod = $newPeriod;
//                 $hasUpdateData = true;
//                 if (!in_array("pledge_period = :pledge_period", $updateFields)) {
//                     $updateFields[] = "pledge_period = :pledge_period";
//                     $updateParams[':pledge_period'] = $newPeriod;
//                 }
//             }
//         }

//         // อัปเดต tbl_pledge
//         if ($hasUpdateData) {
//             $updateParams[':pledge_id'] = $pledgeId;
//             $sqlUpdate = "UPDATE tbl_pledge SET " . implode(', ', $updateFields) . " WHERE pledge_id = :pledge_id";
//             $stmtUpdate = $db->prepare($sqlUpdate);
//             $stmtUpdate->execute($updateParams);
//         }

//         // อัปเดตตารางดอกเบี้ย ถ้ามีการเปลี่ยน pledge_cost_start
//         if ($pledgeCostStartChanged) {
//             $inmTotal = $updateParams[':pledge_cost_start'] * 0.08;

//             $stmt = $db->prepare("SELECT * FROM tbl_interest_money WHERE pledge_id = ?");
//             $stmt->execute([$pledgeId]);
//             $interestMoney = $stmt->fetch(PDO::FETCH_ASSOC);

//             if ($interestMoney && $pledgePeriod > 0) {
//                 $inm_id = $interestMoney['inm_id'];

//                 $stmtRounds = $db->prepare("SELECT * FROM tbl_interest_round WHERE inm_id = :inm_id ORDER BY inm_round ASC LIMIT 10");
//                 $stmtRounds->execute([':inm_id' => $inm_id]);
//                 $interestRounds = $stmtRounds->fetchAll(PDO::FETCH_ASSOC);

//                 $stmtUpdateRound = $db->prepare("UPDATE tbl_interest_round SET inm_start_date = :start_date, inm_end_date = :end_date, inm_total = :inm_total WHERE inm_auto_id = :id");

//                 $currentDate = new DateTime($oldPledge['pledge_date']);
//                 $today = new DateTime();

//                 foreach ($interestRounds as $i => $round) {
//                     $start = clone $currentDate;
//                     $end = clone $currentDate;
//                     $end->modify("+$pledgePeriod days");

//                     $inm_start_date_dt = new DateTime($round['inm_start_date']);
//                     if ($inm_start_date_dt < $today) {
//                         // ข้ามการอัปเดต แต่อัปเดต currentDate ให้ต่อจาก end_date เดิมของรอบนี้
//                         $currentDate = new DateTime($round['inm_end_date']);
//                         continue;
//                     }

//                     $stmtUpdateRound->execute([
//                         ':start_date' => $start->format('Y-m-d'),
//                         ':end_date' => $end->format('Y-m-d'),
//                         ':inm_total' => $inmTotal,
//                         ':id' => $round['inm_auto_id']
//                     ]);

//                     // ใช้ end_date ที่เพิ่งคำนวณนี้ต่อ
//                     $currentDate = $end;
//                 }
//             }
//         }

//         $db->commit();

//         // ดึงข้อมูลล่าสุดส่งกลับ
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $pledge = $stmt->fetch(PDO::FETCH_ASSOC);

//         echo json_encode([
//             'status' => 'success',
//             'pledge' => $pledge,
//             'pledge_date' => toThaiDate($pledge['pledge_date']),
//             'pledge_end_date' => toThaiDate($pledge['pledge_end_date']),
//             'pledge_time_start' => toThaiDateTime($pledge['pledge_time_start']),
//         ]);
//     } catch (Exception $e) {
//         $db->rollBack();
//         echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
//     }
// }

//ข้างบนเก็บไว้เพราะใช้ได้

// if (isset($_POST['edit_pledge_save']) && isset($_POST['pledge_id'])) {
//     $pledgeId = $_POST['pledge_id'];
//     try {
//         $db->beginTransaction();

//         // ดึงข้อมูล pledge เดิม
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $oldPledge = $stmt->fetch(PDO::FETCH_ASSOC);
//         if (!$oldPledge) throw new Exception("ไม่พบข้อมูล Pledge ID: $pledgeId");

//         // ฟังก์ชันช่วยแปลงวันที่
//         function fromThaiDateToYmd($thaiDate) {
//             if (empty($thaiDate) || $thaiDate == '-') return null;
//             $months = [
//                 'ม.ค.' => 1, 'ก.พ.' => 2, 'มี.ค.' => 3, 'เม.ย.' => 4,
//                 'พ.ค.' => 5, 'มิ.ย.' => 6, 'ก.ค.' => 7, 'ส.ค.' => 8,
//                 'ก.ย.' => 9, 'ต.ค.' => 10, 'พ.ย.' => 11, 'ธ.ค.' => 12
//             ];
//             $parts = explode('/', $thaiDate);
//             if (count($parts) !== 3) return null;
//             $day = intval($parts[0]);
//             $month = $months[trim($parts[1])] ?? 0;
//             $year = intval($parts[2]) - 543;
//             return sprintf('%04d-%02d-%02d', $year, $month, $day);
//         }

//         function toThaiDate($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             return "$day/$month/$year";
//         }

//         function toThaiDateTime($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             $time = $dt->format('H:i');
//             return "$day/$month/$year $time";
//         }

//         $fieldsToCheck = [
//             'pledge_date', 'pledge_end_date', 'pledge_status',
//             'pledge_period', 'pledge_cost_total_all',
//             'pledge_cost_start', 'pledge_time_start',
//         ];

//         $hasUpdateData = false;
//         $pledgeCostStartChanged = false;
//         $updateFields = [];
//         $updateParams = [];
//         $pledgePeriod = $oldPledge['pledge_period'];

//         foreach ($fieldsToCheck as $field) {
//             if (isset($_POST[$field])) {
//                 $newVal = $_POST[$field];

//                 if (in_array($field, ['pledge_date', 'pledge_end_date'])) {
//                     $newValDb = fromThaiDateToYmd($newVal) ?? $oldPledge[$field];
//                 } elseif ($field == 'pledge_time_start') {
//                     $dtParts = explode(' ', $newVal, 2);
//                     $datePart = fromThaiDateToYmd($dtParts[0] ?? '') ?? substr($oldPledge[$field], 0, 10);
//                     $timePart = isset($dtParts[1]) ? $dtParts[1] : substr($oldPledge[$field], 11, 8);  // ใช้เวลาเดิมจากฐานข้อมูล
//                     $newValDb = "$datePart $timePart";
//                 } else {
//                     $newValDb = $newVal;
//                 }

//                 if ($newValDb != $oldPledge[$field]) {
//                     $hasUpdateData = true;
//                     $updateFields[] = "$field = :$field";
//                     $updateParams[":$field"] = $newValDb;

//                     if ($field === 'pledge_period') $pledgePeriod = (int)$newValDb;
//                     if ($field === 'pledge_cost_start') $pledgeCostStartChanged = true;
//                 }
//             }
//         }

//         // อัปเดตสถานะสินค้า
//         if (!empty($_POST['product_status_updates'])) {
//             $productStatusUpdates = json_decode($_POST['product_status_updates'], true);
//             if (is_array($productStatusUpdates)) {
//                 $stmtUpdateProduct = $db->prepare("UPDATE tbl_product SET pro_status = :pro_status WHERE pro_id = :pro_id");
//                 foreach ($productStatusUpdates as $pro_id => $new_status) {
//                     $stmtUpdateProduct->execute([':pro_status' => $new_status, ':pro_id' => $pro_id]);
//                 }
//             }
//         }

//         // คำนวณ pledge_cost_start ใหม่
//         $stmt = $db->prepare("SELECT SUM(pr.pro_cost) AS total_cost 
//             FROM tbl_pledge_detail pd 
//             JOIN tbl_product pr ON pd.pro_id = pr.pro_id 
//             WHERE pd.pledge_id = ? AND pr.pro_status = 1");
//         $stmt->execute([$pledgeId]);
//         $totalProCost = $stmt->fetchColumn() ?? 0;

//         if (!$pledgeCostStartChanged && $totalProCost != $oldPledge['pledge_cost_start']) {
//             $pledgeCostStartChanged = true;
//             $hasUpdateData = true;
//             $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//             $updateParams[':pledge_cost_start'] = $totalProCost;
//         } elseif ($pledgeCostStartChanged) {
//             $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//             $updateParams[':pledge_cost_start'] = $_POST['pledge_cost_start'];
//         }

//         // ปรับ pledge_period ตาม pledge_cost_start
//         if ($pledgeCostStartChanged) {
//             $newPledgeCostStart = $updateParams[':pledge_cost_start'];
//             $newPeriod = $newPledgeCostStart == 0 ? 0 : ($newPledgeCostStart < 1000 ? 7 : 15);

//             if ($newPeriod != $oldPledge['pledge_period']) {
//                 $pledgePeriod = $newPeriod;
//                 $hasUpdateData = true;
//                 if (!in_array("pledge_period = :pledge_period", $updateFields)) {
//                     $updateFields[] = "pledge_period = :pledge_period";
//                     $updateParams[':pledge_period'] = $newPeriod;
//                 }
//             }
//         }

//         // ตรวจสอบว่าไม่มีสินค้าที่มี pro_status = 1 (สถานะเปิด)
//         $stmtCheckStatus = $db->prepare("SELECT COUNT(*) FROM tbl_product WHERE pro_status = 1 AND pro_id IN (SELECT pro_id FROM tbl_pledge_detail WHERE pledge_id = ?)");
//         $stmtCheckStatus->execute([$pledgeId]);
//         $proStatusCount = $stmtCheckStatus->fetchColumn();

//         if ($proStatusCount == 0) {
//             // ถ้าไม่มีสินค้าที่มี pro_status = 1 ให้เปลี่ยน pledge_status เป็น 0
//             $hasUpdateData = true;
//             $updateFields[] = "pledge_status = :pledge_status";
//             $updateParams[':pledge_status'] = 0; // ตั้งค่า pledge_status เป็น 0
//         }

//         // อัปเดต tbl_pledge
//         if ($hasUpdateData) {
//             $updateParams[':pledge_id'] = $pledgeId;
//             $sqlUpdate = "UPDATE tbl_pledge SET " . implode(', ', $updateFields) . " WHERE pledge_id = :pledge_id";
//             $stmtUpdate = $db->prepare($sqlUpdate);
//             $stmtUpdate->execute($updateParams);
//         }

//         // อัปเดตตารางดอกเบี้ย ถ้ามีการเปลี่ยน pledge_cost_start
//         if ($pledgeCostStartChanged) {
//             $inmTotal = $updateParams[':pledge_cost_start'] * 0.08;

//             $stmt = $db->prepare("SELECT * FROM tbl_interest_money WHERE pledge_id = ?");
//             $stmt->execute([$pledgeId]);
//             $interestMoney = $stmt->fetch(PDO::FETCH_ASSOC);

//             if ($interestMoney && $pledgePeriod > 0) {
//                 $inm_id = $interestMoney['inm_id'];

//                 $stmtRounds = $db->prepare("SELECT * FROM tbl_interest_round WHERE inm_id = :inm_id ORDER BY inm_round ASC LIMIT 10");
//                 $stmtRounds->execute([':inm_id' => $inm_id]);
//                 $interestRounds = $stmtRounds->fetchAll(PDO::FETCH_ASSOC);

//                 $stmtUpdateRound = $db->prepare("UPDATE tbl_interest_round SET inm_start_date = :start_date, inm_end_date = :end_date, inm_total = :inm_total WHERE inm_auto_id = :id");

//                 $currentDate = new DateTime($oldPledge['pledge_date']);
//                 $today = new DateTime();

//                 foreach ($interestRounds as $i => $round) {
//                     $start = clone $currentDate;
//                     $end = clone $currentDate;
//                     $end->modify("+$pledgePeriod days");

//                     $inm_start_date_dt = new DateTime($round['inm_start_date']);
//                     if ($inm_start_date_dt < $today) {
//                         // ข้ามการอัปเดต แต่อัปเดต currentDate ให้ต่อจาก end_date เดิมของรอบนี้
//                         $currentDate = new DateTime($round['inm_end_date']);
//                         continue;
//                     }

//                     $stmtUpdateRound->execute([
//                         ':start_date' => $start->format('Y-m-d'),
//                         ':end_date' => $end->format('Y-m-d'),
//                         ':inm_total' => $inmTotal,
//                         ':id' => $round['inm_auto_id']
//                     ]);

//                     // ใช้ end_date ที่เพิ่งคำนวณนี้ต่อ
//                     $currentDate = $end;
//                 }
//             }
//         }

//         $db->commit();

//         // ดึงข้อมูลล่าสุดส่งกลับ
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $pledge = $stmt->fetch(PDO::FETCH_ASSOC);

//         echo json_encode([
//             'status' => 'success',
//             'pledge' => $pledge,
//             'pledge_date' => toThaiDate($pledge['pledge_date']),
//             'pledge_end_date' => toThaiDate($pledge['pledge_end_date']),
//             'pledge_time_start' => toThaiDateTime($pledge['pledge_time_start']),
//         ]);
//     } catch (Exception $e) {
//         $db->rollBack();
//         echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
//     }
// }

//เหมือนเดิมข้างบนมันใช้ได้!

// if (isset($_POST['edit_pledge_save']) && isset($_POST['pledge_id'])) {
//     $pledgeId = $_POST['pledge_id'];
//     try {
//         // เริ่มต้นการทำธุรกรรม
//         $db->beginTransaction();

//         // ดึงข้อมูล pledge เดิม
//         $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
//         $stmt->execute([$pledgeId]);
//         $oldPledge = $stmt->fetch(PDO::FETCH_ASSOC);
//         if (!$oldPledge) throw new Exception("ไม่พบข้อมูล Pledge ID: $pledgeId");

//         // ตั้งค่า Timezone ให้ตรงกับเวลาประเทศไทย
//         date_default_timezone_set('Asia/Bangkok');

//         // ฟังก์ชันช่วยแปลงวันที่
//         function fromThaiDateToYmd($thaiDate) {
//             if (empty($thaiDate) || $thaiDate == '-') return null;
//             $months = [
//                 'ม.ค.' => 1, 'ก.พ.' => 2, 'มี.ค.' => 3, 'เม.ย.' => 4,
//                 'พ.ค.' => 5, 'มิ.ย.' => 6, 'ก.ค.' => 7, 'ส.ค.' => 8,
//                 'ก.ย.' => 9, 'ต.ค.' => 10, 'พ.ย.' => 11, 'ธ.ค.' => 12
//             ];
//             $parts = explode('/', $thaiDate);
//             if (count($parts) !== 3) return null;
//             $day = intval($parts[0]);
//             $month = $months[trim($parts[1])] ?? 0;
//             $year = intval($parts[2]) - 543;
//             return sprintf('%04d-%02d-%02d', $year, $month, $day);
//         }

//         // ฟังก์ชันช่วยแปลงวันที่เวลาเป็นแบบไทย
//         function toThaiDate($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             return "$day/$month/$year";
//         }

//         // ฟังก์ชันช่วยแปลงวันที่เวลาเป็นแบบไทย
//         function toThaiDateTime($datetimeStr) {
//             if (empty($datetimeStr)) return "-";
//             $dt = new DateTime($datetimeStr);
//             $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
//             $day = $dt->format('d');
//             $month = $months[(int)$dt->format('m') - 1];
//             $year = (int)$dt->format('Y') + 543;
//             $time = $dt->format('H:i');
//             return "$day/$month/$year $time";
//         }

//         // เพิ่มฟังก์ชันการอัปเดตข้อมูล
//         $fieldsToCheck = [
//             'pledge_date', 'pledge_end_date', 'pledge_status',
//             'pledge_period', 'pledge_cost_total_all',
//             'pledge_cost_start', 'pledge_time_start',
//         ];

//         $hasUpdateData = false;
//         $pledgeCostStartChanged = false;
//         $updateFields = [];
//         $updateParams = [];
//         $pledgePeriod = $oldPledge['pledge_period'];

//         foreach ($fieldsToCheck as $field) {
//             if (isset($_POST[$field])) {
//                 $newVal = $_POST[$field];

//                 if (in_array($field, ['pledge_date', 'pledge_end_date'])) {
//                     // เปลี่ยนแปลงการจัดการเวลาให้รวมไปในฐานข้อมูล
//                     $newValDb = fromThaiDateToYmd($newVal);
//                     if ($newValDb !== null) {
//                         $newValDb = $newValDb . ' ' . date('H:i:s'); // เพิ่มเวลาปัจจุบันเข้าไป
//                     } else {
//                         $newValDb = $oldPledge[$field]; // ใช้ค่าเดิมถ้าไม่สามารถแปลงได้
//                     }
//                 } elseif ($field == 'pledge_time_start') {
//                     $dtParts = explode(' ', $newVal, 2);
//                     $datePart = fromThaiDateToYmd($dtParts[0] ?? '') ?? substr($oldPledge[$field], 0, 10);
//                     $timePart = isset($dtParts[1]) ? $dtParts[1] : substr($oldPledge[$field], 11, 8);  // ใช้เวลาเดิมจากฐานข้อมูล
//                     $newValDb = "$datePart $timePart";
//                 } else {
//                     $newValDb = $newVal;
//                 }

//                 if ($newValDb != $oldPledge[$field]) {
//                     $hasUpdateData = true;
//                     $updateFields[] = "$field = :$field";
//                     $updateParams[":$field"] = $newValDb;

//                     if ($field === 'pledge_period') $pledgePeriod = (int)$newValDb;
//                     if ($field === 'pledge_cost_start') $pledgeCostStartChanged = true;
//                 }
//             }
//         }

//         // ตรวจสอบว่า pro_status = 1 มีหรือไม่
//         $stmt = $db->prepare("SELECT COUNT(*) FROM tbl_product pr 
//                               JOIN tbl_pledge_detail pd ON pr.pro_id = pd.pro_id
//                               WHERE pd.pledge_id = ? AND pr.pro_status = 1");
//         $stmt->execute([$pledgeId]);
//         $hasActiveProduct = $stmt->fetchColumn() > 0;

//         // ถ้าไม่มีสินค้า pro_status = 1
//         if (!$hasActiveProduct) {
//             // อัปเดต pledge_end_date เป็นวันปัจจุบัน พร้อมเวลา
//             $currentDateTime = (new DateTime())->format('Y-m-d H:i:s');
//             $updateFields[] = "pledge_end_date = :pledge_end_date";
//             $updateParams[':pledge_end_date'] = $currentDateTime;
//         }

//         // อัปเดตสถานะสินค้า
//         if (!empty($_POST['product_status_updates'])) {
//             $productStatusUpdates = json_decode($_POST['product_status_updates'], true);
//             if (is_array($productStatusUpdates)) {
//                 $stmtUpdateProduct = $db->prepare("UPDATE tbl_product SET pro_status = :pro_status WHERE pro_id = :pro_id");
//                 foreach ($productStatusUpdates as $pro_id => $new_status) {
//                     $stmtUpdateProduct->execute([':pro_status' => $new_status, ':pro_id' => $pro_id]);
//                 }
//             }
//         }

//         // คำนวณ pledge_cost_start ใหม่
//         $stmt = $db->prepare("SELECT SUM(pr.pro_cost) AS total_cost 
//             FROM tbl_pledge_detail pd 
//             JOIN tbl_product pr ON pd.pro_id = pr.pro_id 
//             WHERE pd.pledge_id = ? AND pr.pro_status = 1");
//         $stmt->execute([$pledgeId]);
//         $totalProCost = $stmt->fetchColumn() ?? 0;

//         // ถ้าไม่มีสินค้า pro_status = 1 ให้เปลี่ยน pledge_status เป็น 0
//         if ($totalProCost == 0) {
//             $updateFields[] = "pledge_status = :pledge_status";
//             $updateParams[':pledge_status'] = 0; // เปลี่ยนสถานะเป็น 0
//         }

//         if (!$pledgeCostStartChanged && $totalProCost != $oldPledge['pledge_cost_start']) {
//             $pledgeCostStartChanged = true;
//             $hasUpdateData = true;
//             $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//             $updateParams[':pledge_cost_start'] = $totalProCost;
//         } elseif ($pledgeCostStartChanged) {
//             $updateFields[] = "pledge_cost_start = :pledge_cost_start";
//             $updateParams[':pledge_cost_start'] = $_POST['pledge_cost_start'];
//         }

//         // ปรับ pledge_period ตาม pledge_cost_start
//         if ($pledgeCostStartChanged) {
//             $newPledgeCostStart = $updateParams[':pledge_cost_start'];
//             // ถ้า pledge_cost_start เป็น 0 ไม่ต้องเปลี่ยนช่วงเวลา
//             if ($newPledgeCostStart == 0) {
//                 // ใช้วันที่เดิมที่มีอยู่
//                 $pledgePeriod = $oldPledge['pledge_period'];
//             } else {
//                 $newPeriod = $newPledgeCostStart < 1000 ? 7 : 15;
//                 if ($newPeriod != $oldPledge['pledge_period']) {
//                     $pledgePeriod = $newPeriod;
//                     $hasUpdateData = true;
//                     if (!in_array("pledge_period = :pledge_period", $updateFields)) {
//                         $updateFields[] = "pledge_period = :pledge_period";
//                         $updateParams[':pledge_period'] = $newPeriod;
//                     }
//                 }
//             }
//         }

//         // ตรวจสอบการอัปเดตที่จำเป็น
//         if ($hasUpdateData) {
//             $updateParams[':pledge_id'] = $pledgeId;
//             $sqlUpdate = "UPDATE tbl_pledge SET " . implode(', ', $updateFields) . " WHERE pledge_id = :pledge_id";
//             $stmtUpdate = $db->prepare($sqlUpdate);
//             $stmtUpdate->execute($updateParams);
//         }

//         // อัปเดต tbl_interest_round
//         if ($pledgeCostStartChanged) {
//             $inmTotal = $updateParams[':pledge_cost_start'] * 0.08;

//             $stmt = $db->prepare("SELECT * FROM tbl_interest_money WHERE pledge_id = ?");
//             $stmt->execute([$pledgeId]);
//             $interestMoney = $stmt->fetch(PDO::FETCH_ASSOC);

//             if ($interestMoney) {
//                 $inm_id = $interestMoney['inm_id'];

//                 $stmtRounds = $db->prepare("SELECT * FROM tbl_interest_round WHERE inm_id = :inm_id ORDER BY inm_round ASC LIMIT 10");
//                 $stmtRounds->execute([':inm_id' => $inm_id]);
//                 $interestRounds = $stmtRounds->fetchAll(PDO::FETCH_ASSOC);

//                 $stmtUpdateRound = $db->prepare("UPDATE tbl_interest_round SET inm_start_date = :start_date, inm_end_date = :end_date, inm_total = :inm_total WHERE inm_auto_id = :id");

//                 $currentDate = new DateTime($oldPledge['pledge_date']);
//                 $today = new DateTime();

//                 foreach ($interestRounds as $i => $round) {
//                     $start = clone $currentDate;
//                     $end = clone $currentDate;
//                     $end->modify("+$pledgePeriod days");

//                     $inm_start_date_dt = new DateTime($round['inm_start_date']);
//                     if ($inm_start_date_dt < $today) {
//                         // ข้ามการอัปเดต แต่อัปเดต currentDate ให้ต่อจาก end_date เดิมของรอบนี้
//                         $currentDate = new DateTime($round['inm_end_date']);
//                         continue;
//                     }

//                     $stmtUpdateRound->execute([ 
//                         ':start_date' => $start->format('Y-m-d'),
//                         ':end_date' => $end->format('Y-m-d'),
//                         ':inm_total' => $inmTotal,
//                         ':id' => $round['inm_auto_id']
//                     ]);

//                     // ใช้ end_date ที่เพิ่งคำนวณนี้ต่อ
//                     $currentDate = $end;
//                 }
//             }
//         }

//         // ยืนยันการทำธุรกรรม
//         $db->commit();

//         // ส่งผลลัพธ์เป็น JSON
//         echo json_encode([
//             'status' => 'success',
//             'message' => 'ข้อมูลได้รับการอัปเดตเรียบร้อยแล้ว',
//             'pledge_id' => $pledgeId
//         ]);
//     } catch (Exception $e) {
//         // ถ้าเกิดข้อผิดพลาดให้ rollback การอัปเดตทั้งหมด
//         $db->rollBack();
//         echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
//     }
// }

//เทสข้างล่างอีกข้างบนก็ใช้ได้แต่ไม่สมบูรณ์ขาด 7

if (isset($_POST['edit_pledge_save']) && isset($_POST['pledge_id'])) {
    $pledgeId = $_POST['pledge_id'];
    try {
        // เริ่มต้นการทำธุรกรรม
        $db->beginTransaction();

        // ดึงข้อมูล pledge เดิม
        $stmt = $db->prepare("SELECT * FROM tbl_pledge WHERE pledge_id = ?");
        $stmt->execute([$pledgeId]);
        $oldPledge = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$oldPledge) throw new Exception("ไม่พบข้อมูล Pledge ID: $pledgeId");

        // ตั้งค่า Timezone ให้ตรงกับเวลาประเทศไทย
        date_default_timezone_set('Asia/Bangkok');

        // ฟังก์ชันช่วยแปลงวันที่
        function fromThaiDateToYmd($thaiDate)
        {
            if (empty($thaiDate) || $thaiDate == '-') return null;
            $months = [
                'ม.ค.' => 1,
                'ก.พ.' => 2,
                'มี.ค.' => 3,
                'เม.ย.' => 4,
                'พ.ค.' => 5,
                'มิ.ย.' => 6,
                'ก.ค.' => 7,
                'ส.ค.' => 8,
                'ก.ย.' => 9,
                'ต.ค.' => 10,
                'พ.ย.' => 11,
                'ธ.ค.' => 12
            ];
            $parts = explode('/', $thaiDate);
            if (count($parts) !== 3) return null;
            $day = intval($parts[0]);
            $month = $months[trim($parts[1])] ?? 0;
            $year = intval($parts[2]) - 543;
            return sprintf('%04d-%02d-%02d', $year, $month, $day);
        }

        // ฟังก์ชันช่วยแปลงวันที่เวลาเป็นแบบไทย
        function toThaiDate($datetimeStr)
        {
            if (empty($datetimeStr)) return "-";
            $dt = new DateTime($datetimeStr);
            $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
            $day = $dt->format('d');
            $month = $months[(int)$dt->format('m') - 1];
            $year = (int)$dt->format('Y') + 543;
            return "$day/$month/$year";
        }

        // ฟังก์ชันช่วยแปลงวันที่เวลาเป็นแบบไทย
        function toThaiDateTime($datetimeStr)
        {
            if (empty($datetimeStr)) return "-";
            $dt = new DateTime($datetimeStr);
            $months = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
            $day = $dt->format('d');
            $month = $months[(int)$dt->format('m') - 1];
            $year = (int)$dt->format('Y') + 543;
            $time = $dt->format('H:i');
            return "$day/$month/$year $time";
        }

        // เพิ่มฟังก์ชันการอัปเดตข้อมูล
        $fieldsToCheck = [
            'pledge_date',
            'pledge_end_date',
            'pledge_status',
            'pledge_period',
            'pledge_cost_total_all',
            'pledge_cost_start',
            'pledge_time_start',
        ];

        $hasUpdateData = false;
        $pledgeCostStartChanged = false;
        $updateFields = [];
        $updateParams = [];
        $pledgePeriod = $oldPledge['pledge_period'];

        foreach ($fieldsToCheck as $field) {
            if (isset($_POST[$field])) {
                $newVal = $_POST[$field];

                if (in_array($field, ['pledge_date', 'pledge_end_date'])) {
                    // เปลี่ยนแปลงการจัดการเวลาให้รวมไปในฐานข้อมูล
                    $newValDb = fromThaiDateToYmd($newVal);
                    if ($newValDb !== null) {
                        $newValDb = $newValDb . ' ' . date('H:i:s'); // เพิ่มเวลาปัจจุบันเข้าไป
                    } else {
                        $newValDb = $oldPledge[$field]; // ใช้ค่าเดิมถ้าไม่สามารถแปลงได้
                    }
                } elseif ($field == 'pledge_time_start') {
                    $dtParts = explode(' ', $newVal, 2);
                    $datePart = fromThaiDateToYmd($dtParts[0] ?? '') ?? substr($oldPledge[$field], 0, 10);
                    $timePart = isset($dtParts[1]) ? $dtParts[1] : substr($oldPledge[$field], 11, 8);  // ใช้เวลาเดิมจากฐานข้อมูล
                    $newValDb = "$datePart $timePart";
                } else {
                    $newValDb = $newVal;
                }

                if ($newValDb != $oldPledge[$field]) {
                    $hasUpdateData = true;
                    $updateFields[] = "$field = :$field";
                    $updateParams[":$field"] = $newValDb;

                    if ($field === 'pledge_period') $pledgePeriod = (int)$newValDb;
                    if ($field === 'pledge_cost_start') $pledgeCostStartChanged = true;
                }
            }
        }

        // ตรวจสอบว่า pro_status = 1 มีหรือไม่
        $stmt = $db->prepare("SELECT COUNT(*) FROM tbl_product pr 
                              JOIN tbl_pledge_detail pd ON pr.pro_id = pd.pro_id
                              WHERE pd.pledge_id = ? AND pr.pro_status = 1");
        $stmt->execute([$pledgeId]);
        $hasActiveProduct = $stmt->fetchColumn() > 0;

        // ถ้าไม่มีสินค้า pro_status = 1
        if (!$hasActiveProduct) {
            // อัปเดต pledge_end_date เป็นวันปัจจุบัน พร้อมเวลา
            $currentDateTime = (new DateTime())->format('Y-m-d H:i:s');
            $updateFields[] = "pledge_end_date = :pledge_end_date";
            $updateParams[':pledge_end_date'] = $currentDateTime;
        }

        // อัปเดตสถานะสินค้า
        if (!empty($_POST['product_status_updates'])) {
            $productStatusUpdates = json_decode($_POST['product_status_updates'], true);
            if (is_array($productStatusUpdates)) {
                $stmtUpdateProduct = $db->prepare("UPDATE tbl_product SET pro_status = :pro_status WHERE pro_id = :pro_id");
                foreach ($productStatusUpdates as $pro_id => $new_status) {
                    $stmtUpdateProduct->execute([':pro_status' => $new_status, ':pro_id' => $pro_id]);
                }
            }
        }

        $stmtmoneyIn = $db->prepare("SELECT COUNT(*) FROM tbl_product pr 
                      JOIN tbl_pledge_detail pd ON pr.pro_id = pd.pro_id
                      WHERE pd.pledge_id = ? AND pr.pro_status = 1");
        $stmtmoneyIn->execute([$pledgeId]);
        $hasActiveProduct = $stmtmoneyIn->fetchColumn() > 0;

        // ถ้าไม่มีสินค้า pro_status = 1
        if (!$hasActiveProduct) {
            // อัปเดต pledge_end_date เป็นวันปัจจุบัน พร้อมเวลา
            $currentDateTime = (new DateTime())->format('Y-m-d H:i:s');
            $updateFields[] = "pledge_end_date = :pledge_end_date";
            $updateParams[':pledge_end_date'] = $currentDateTime;

            // อัปเดต inm_status เป็น 7 ใน tbl_interest_round
            $stmtCheckInm = $db->prepare("SELECT * FROM tbl_interest_money WHERE pledge_id = ?");
            $stmtCheckInm->execute([$pledgeId]);
            $interestMoney = $stmtCheckInm->fetch(PDO::FETCH_ASSOC);

            if ($interestMoney) {
                $inm_id = $interestMoney['inm_id'];

                // อัปเดต inm_status เป็น 7 สำหรับทุกแถวที่มี inm_status = 0
                $stmtUpdateInmStatus = $db->prepare("UPDATE tbl_interest_round 
                                                    SET inm_status = 7 
                                                    WHERE inm_id = :inm_id AND inm_status = 0");
                $stmtUpdateInmStatus->execute([':inm_id' => $inm_id]);
            }
        }


        // คำนวณ pledge_cost_start ใหม่
        $stmt = $db->prepare("SELECT SUM(pr.pro_cost) AS total_cost 
            FROM tbl_pledge_detail pd 
            JOIN tbl_product pr ON pd.pro_id = pr.pro_id 
            WHERE pd.pledge_id = ? AND pr.pro_status = 1");
        $stmt->execute([$pledgeId]);
        $totalProCost = $stmt->fetchColumn() ?? 0;

        // ถ้าไม่มีสินค้า pro_status = 1 ให้เปลี่ยน pledge_status เป็น 0
        if ($totalProCost == 0) {
            $updateFields[] = "pledge_status = :pledge_status";
            $updateParams[':pledge_status'] = 0; // เปลี่ยนสถานะเป็น 0
        }

        if (!$pledgeCostStartChanged && $totalProCost != $oldPledge['pledge_cost_start']) {
            $pledgeCostStartChanged = true;
            $hasUpdateData = true;
            $updateFields[] = "pledge_cost_start = :pledge_cost_start";
            $updateParams[':pledge_cost_start'] = $totalProCost;
        } elseif ($pledgeCostStartChanged) {
            $updateFields[] = "pledge_cost_start = :pledge_cost_start";
            $updateParams[':pledge_cost_start'] = $_POST['pledge_cost_start'];
        }

        // ปรับ pledge_period ตาม pledge_cost_start
        if ($pledgeCostStartChanged) {
            $newPledgeCostStart = $updateParams[':pledge_cost_start'];
            // ถ้า pledge_cost_start เป็น 0 ไม่ต้องเปลี่ยนช่วงเวลา
            if ($newPledgeCostStart == 0) {
                // ใช้วันที่เดิมที่มีอยู่
                $pledgePeriod = $oldPledge['pledge_period'];
            } else {
                $newPeriod = $newPledgeCostStart < 1000 ? 7 : 15;
                if ($newPeriod != $oldPledge['pledge_period']) {
                    $pledgePeriod = $newPeriod;
                    $hasUpdateData = true;
                    if (!in_array("pledge_period = :pledge_period", $updateFields)) {
                        $updateFields[] = "pledge_period = :pledge_period";
                        $updateParams[':pledge_period'] = $newPeriod;
                    }
                }
            }
        }

        // ตรวจสอบการอัปเดตที่จำเป็น
        if ($hasUpdateData) {
            $updateParams[':pledge_id'] = $pledgeId;
            $sqlUpdate = "UPDATE tbl_pledge SET " . implode(', ', $updateFields) . " WHERE pledge_id = :pledge_id";
            $stmtUpdate = $db->prepare($sqlUpdate);
            $stmtUpdate->execute($updateParams);
        }

        // อัปเดต tbl_interest_round
        if ($pledgeCostStartChanged) {
            // คำนวณดอกเบี้ยใหม่จาก pledge_cost_start ปัจจุบัน
            $newCostStart = $updateParams[':pledge_cost_start'] ?? $oldPledge['pledge_cost_start'];
            $inmTotal = (float)$newCostStart * 0.08;

            $stmt = $db->prepare("SELECT * FROM tbl_interest_money WHERE pledge_id = ?");
            $stmt->execute([$pledgeId]);
            $interestMoney = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($interestMoney) {
                $inm_id = $interestMoney['inm_id'];

                // ดึงทุกรอบเรียงตามรอบที่ 1 → ล่าสุด
                $stmtRounds = $db->prepare("
            SELECT inm_auto_id, inm_round, inm_start_date, inm_end_date, inm_status 
            FROM tbl_interest_round 
            WHERE inm_id = :inm_id 
            ORDER BY inm_round ASC
        ");
                $stmtRounds->execute([':inm_id' => $inm_id]);
                $interestRounds = $stmtRounds->fetchAll(PDO::FETCH_ASSOC);

                $stmtUpdateRound = $db->prepare("
            UPDATE tbl_interest_round 
            SET inm_start_date = :start_date, 
                inm_end_date = :end_date, 
                inm_total = :inm_total 
            WHERE inm_auto_id = :id
        ");

                // เริ่มนับจากวันที่ pledge_date
                $currentDate = new DateTime($oldPledge['pledge_date']);

                foreach ($interestRounds as $round) {
                    // ✅ คำนวณเฉพาะแถวที่ inm_status = 0
                    if ((int)$round['inm_status'] === 0) {
                        $start = clone $currentDate;
                        $end = clone $currentDate;
                        $end->modify("+$pledgePeriod days");

                        // อัปเดตค่าทั้ง 3 ช่อง แม้ค่าจะเท่าเดิม
                        $stmtUpdateRound->execute([
                            ':start_date' => $start->format('Y-m-d'),
                            ':end_date' => $end->format('Y-m-d'),
                            ':inm_total' => $inmTotal,
                            ':id' => $round['inm_auto_id']
                        ]);

                        // ให้รอบถัดไปเริ่มต่อจาก end_date ที่เพิ่งคำนวณ
                        $currentDate = clone $end;
                    } else {
                        // ถ้า inm_status != 0 ให้ใช้ end_date เดิมเป็นฐานต่อ
                        $currentDate = new DateTime($round['inm_end_date']);
                    }
                }
            }
        }


        // ยืนยันการทำธุรกรรม
        $db->commit();

        // ส่งผลลัพธ์เป็น JSON
        echo json_encode([
            'status' => 'success',
            'message' => 'ข้อมูลได้รับการอัปเดตเรียบร้อยแล้ว',
            'pledge_id' => $pledgeId
        ]);
    } catch (Exception $e) {
        // ถ้าเกิดข้อผิดพลาดให้ rollback การอัปเดตทั้งหมด
        $db->rollBack();
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}

//เริ่มทำการสรุปยอดตั้งแต่ตรงนี้เป็นต้นไป
/**
 * ฟังก์ชันสรุปยอดรายวันสำหรับ update_interest
 *
 * @param PDO $db
 * @param array $newQuantities  // ['inm_auto_id' => new_inm_quantity_money]
 * @param string|null $date     // วันที่สรุป (format 'Y-m-d') ถ้า null = วันนี้
 * @return array                // รายงานการเปลี่ยนแปลง
 */
// function checkTodayAllWeek(PDO $db, array $updatedRows, ?string $date = null) {
//     if ($date === null) $date = date('Y-m-d');

//     $totalAll = 0;
//     $totalInterest = 0;

//     foreach ($updatedRows as $row) {
//         $totalAll += (float) $row['inm_total'];
//         $totalInterest += (float) $row['inm_quantity_money'];
//     }

//     // ตรวจสอบว่ามี record ของวันนี้หรือไม่
//     $stmtCheck = $db->prepare("SELECT * FROM tbl_summary_daily WHERE sum_date = ?");
//     $stmtCheck->execute([$date]);
//     $summary = $stmtCheck->fetch(PDO::FETCH_ASSOC);

//     if ($summary) {
//         // update แบบบวกค่าเดิม
//         $stmtUpd = $db->prepare("
//             UPDATE tbl_summary_daily
//             SET 
//                 total_all = total_all + ?,
//                 total_interest = total_interest + ?,
//                 last_update = NOW()
//             WHERE sum_date = ?
//         ");
//         $stmtUpd->execute([$totalAll, $totalInterest, $date]);
//     } else {
//         // insert ถ้ายังไม่มี
//         $stmtIns = $db->prepare("
//             INSERT INTO tbl_summary_daily
//             (sum_date, total_all, total_interest, total_income, total_expense, total_pledge, last_update)
//             VALUES (?, ?, ?, 0, 0, 0, NOW())
//         ");
//         $stmtIns->execute([$date, $totalAll, $totalInterest]);
//     }
// }

//--------------->

function checkTodayAllWeek(PDO $db, array $data, ?string $date = null, string $source = 'interest')
{
    if ($date === null) $date = date('Y-m-d');

    $stmtCheck = $db->prepare("SELECT * FROM tbl_summary_daily WHERE sum_date = ?");
    $stmtCheck->execute([$date]);
    $summary = $stmtCheck->fetch(PDO::FETCH_ASSOC);

    if ($source === 'interest') {
        $totalAll = 0;
        $totalInterest = 0;
        foreach ($data as $row) {
            $totalAll += (float)$row['inm_total'];
            $totalInterest += (float)$row['inm_quantity_money'];
        }
        $updateSQL = "UPDATE tbl_summary_daily SET total_all = total_all + ?, total_interest = total_interest + ?, last_update = NOW() WHERE sum_date = ?";
        $insertSQL = "INSERT INTO tbl_summary_daily (sum_date, total_all, total_interest, last_update) VALUES (?, ?, ?, NOW())";

        if ($summary) {
            $db->prepare($updateSQL)->execute([$totalAll, $totalInterest, $date]);
        } else {
            $db->prepare($insertSQL)->execute([$date, $totalAll, $totalInterest]);
        }
    } elseif ($source === 'pledge') {
        $expense = (float)($data['pledge_cost_start'] ?? 0);
        $pledge = (float)($data['pledge_cost_total_all'] ?? 0);
        if ($summary) {
            $db->prepare("UPDATE tbl_summary_daily SET total_expense = total_expense + ?, total_pledge = total_pledge + ?, last_update = NOW() WHERE sum_date = ?")
                ->execute([$expense, $pledge, $date]);
        } else {
            $db->prepare("INSERT INTO tbl_summary_daily (sum_date, total_expense, total_pledge, last_update) VALUES (?, ?, ?, NOW())")
                ->execute([$date, $expense, $pledge]);
        }
    } elseif ($source === 'product') {
        //  ส่วนที่แก้ไขใหม่: คำนวณรายรับจากการ ไถ่ถอน และ ขายขาด
        $incomeAdd = 0; // ยอดไถ่ถอน
        $sellAdd = 0;   // ยอดขายขาด
        foreach ($data as $row) {
            $amt = (float)($row['amount'] ?? 0);
            if ($row['action'] === 'redeem') $incomeAdd += $amt;
            if ($row['action'] === 'sold_out') $sellAdd += $amt;
        }
        $totalAdd = $incomeAdd + $sellAdd; // รวมเป็นรายรับทั้งหมดของรายการนี้

        if ($summary) {
            $db->prepare("UPDATE tbl_summary_daily SET total_income = total_income + ?, total_sell = total_sell + ?, total_all = total_all + ?, last_update = NOW() WHERE sum_date = ?")
                ->execute([$incomeAdd, $sellAdd, $totalAdd, $date]);
        } else {
            $db->prepare("INSERT INTO tbl_summary_daily (sum_date, total_income, total_sell, total_all, last_update) VALUES (?, ?, ?, ?, NOW())")
                ->execute([$date, $incomeAdd, $sellAdd, $totalAdd]);
        }
    }
}

function getSummaryDaily(PDO $db, ?string $date = null): array
{
    if (!$date) $date = date('Y-m-d');

    $stmt = $db->prepare("
        SELECT
            total_pledge,
            total_income,
            IFNULL(total_sell,0) AS total_sell,
            total_interest,
            total_expense,
            -- คำนวณรายรับสุทธิ: (รายรับ + ขาย + ดอกเบี้ย) - รายจ่าย
            ((total_income + IFNULL(total_sell,0) + total_interest) - total_expense) AS net_profit
        FROM tbl_summary_daily
        WHERE sum_date = ?
    ");
    $stmt->execute([$date]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        return $row;
    } else {
        return [
            'total_pledge' => 0,
            'total_income' => 0,
            'total_sell' => 0,
            'total_interest' => 0,
            'total_expense' => 0,
            'net_profit' => 0
        ];
    }
}

/**
 * ดึงข้อมูลสรุปยอดรายวันย้อนหลัง (กราฟ)
 */
function getSummaryRangeDaily(PDO $db, int $days = 7): array
{
    $stmt = $db->prepare("
        SELECT sum_date, total_pledge, total_income, total_sell, total_interest, total_expense, total_all
        FROM tbl_summary_daily
        ORDER BY sum_date DESC
        LIMIT ?
    ");
    $stmt->bindValue(1, $days, PDO::PARAM_INT);
    $stmt->execute();
    return array_reverse($stmt->fetchAll(PDO::FETCH_ASSOC)); // กลับลำดับจากเก่าสุดไปใหม่สุด
}

// API สำหรับ fetch ข้อมูล
if (isset($_GET['get_summary'])) {
    $date = $_GET['date'] ?? date('Y-m-d');
    $result = getSummaryDaily($db, $date);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result);
    exit;
}

if (isset($_GET['get_summary_range'])) {
    $days = intval($_GET['days'] ?? 7);
    $result = getSummaryRangeDaily($db, $days);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($result);
    exit;
}


/**
 * ฟังก์ชันดึงสรุปยอดรายเดือนของปีที่ระบุ
 */
function getSummaryMonthlyDetail(PDO $db, string $month, string $year): array
{
    $stmt = $db->prepare("
        SELECT 
            sum_date, 
            total_pledge, 
            total_income, 
            total_sell, 
            total_interest, 
            total_expense,
            -- คำนวณกำไรสุทธิของวันนั้นๆ
            ((total_income + IFNULL(total_sell,0) + total_interest) - total_expense) AS net_profit
        FROM tbl_summary_daily 
        WHERE MONTH(sum_date) = ? AND YEAR(sum_date) = ?
        ORDER BY sum_date ASC
    ");
    $stmt->execute([$month, $year]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if (isset($_GET['get_summary_monthly_detail'])) {
    // กรองข้อมูลให้เป็นตัวเลขเท่านั้น และเติม 0 ข้างหน้าเดือนถ้ามีหลักเดียว
    $month = isset($_GET['month']) ? str_pad((int)$_GET['month'], 2, '0', STR_PAD_LEFT) : date('m');
    $year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

    $result = getSummaryMonthlyDetail($db, $month, $year);

    // จัดการกรณีไม่พบข้อมูลในเดือนนั้น
    if (empty($result)) {
        echo json_encode(["status" => "success", "data" => [], "message" => "No data found"]);
    } else {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(["status" => "success", "data" => $result]);
    }
    exit;
}
