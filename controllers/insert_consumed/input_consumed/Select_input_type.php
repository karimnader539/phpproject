<?php

if (isset($_GET["input_type"])) {

    $input_type = $_GET["input_type"];

    if ($input_type == 1) { // جهاز دائم
        echo '
                <fieldset > <legend> تحديد عدد الاجهزة</legend>
                    <table>
                        <tr><td><b>عدد الاجهزة</b></td><td><input type="text" name="devices_num" style="width: 40%" id="devices_num" oninput="devices_num_display()" value="1"></td></tr></table>
                    <table id="serial_num"><tr><td><b>رقم مسلسل1</td> <td><input type="text"  name="Serial_NO1" ></td></tr></table>
                </fieldset>
            ';
    } elseif ($input_type == 2) { // جهاز مستهلك
        echo '
                <fieldset > <legend> تحديد عدد الاجهزة</legend>
                    <table>
                        <tr>
                            <td><b>الوحده</td> <td><input type="text"  name="Unit"  ></td>
                        </tr>
                        <tr>
                            <td><b>عدد الاجهزة</b></td><td><input type="text" name="devices_num" id="devices_num" ></td>
                        </tr>                
                   </table>
                </fieldset>
                <div id="serial_num"></div>
           ';
    }
}

