<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
        <link href="../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen"> 
     

    </head>
    <body>

        <?php
        session_start();

        if (isset($_SESSION['3ohda_userstate'])) {
            ?>
            <header id="mainHeader">
                <img src="../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
                <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
                <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع </p>
                <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
                
                <nav class="main-nav">
                    <ul>
                        <li><a href="../../index.php" title="HomePage" >الصفحة الرئيسية</a></li>
                        <li> <a href="edit_users/user.php" >ادارة المستخدمين</a></li>
                        <li class="dropdown"><a href="edit_code/code.php" class="dropbtn" >تعديل اكواد</a>
                                <div class="dropdown-content">
                                    <a href="edit_code/edit_input_dir/dir.php" >تعديل جهات التوريد</a>
                                    <a href="edit_code/edit_maintainance_co/maintainance_co.php" >تعديل شركات الصيانة</a>
                                    <a href="edit_code/edit_type/type.php">تعديل الانواع</a>                                 
                                    <a href="edit_code/edit_model/model.php" >تعديل الماركة والموديل</a>
                                    <a href="edit_code/edit_output_dir/dir.php" >تعديل جهات الصرف</a>  
                                    <a href="edit_code/edit_out2_receiver/out2_receiver.php">تعديل ظباط العهدة  </a>
                                    <a href="device_notes.php">تعديل ملاحظات الأجهزة</a>
                                    <?php if ($_SESSION['3ohda_userstate'] == "admin") { ?>
                                        <a href="../../logs_board/logs.php">سجل النشاطات</a>
                                    <?php } ?>
                                    
                                </div>
                            </li>
                        
                        <li><a href="../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li> 
                    </ul>
                </nav>
            </header>
            <h1 align="center">إدارة قواعد البيانات</h1>
            <section class="ent-module-grid">
                <a class="ent-module-card" href="edit_users/user.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></span><div class="ent-module-body"><h3>إدارة المستخدمين</h3><p>إنشاء وتعديل حسابات وصلاحيات مستخدمي النظام.</p></div></a>
                <a class="ent-module-card" href="edit_code/code.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h10"/></svg></span><div class="ent-module-body"><h3>إدارة الأكواد الأساسية</h3><p>الأنواع، الماركات والموديلات والمستهلكات، الجهات وشركات الصيانة.</p></div></a>
                <a class="ent-module-card" href="device_notes.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg></span><div class="ent-module-body"><h3>ملاحظات الأجهزة</h3><p>تعديل وتوثيق ملاحظات وسجل التحديثات لكل جهاز.</p></div></a>
                <a class="ent-module-card" href="../../dashboard/dashboard.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19h16"/><rect x="6" y="10" width="3" height="6" rx="1"/><rect x="11" y="6" width="3" height="10" rx="1"/><rect x="16" y="12" width="3" height="4" rx="1"/></svg></span><div class="ent-module-body"><h3>الإحصائيات والتحليلات</h3><p>لوحة المؤشرات والرسوم البيانية التفاعلية الشاملة.</p></div></a>
                <?php if ($_SESSION['3ohda_userstate'] == "admin") { ?>
                <a class="ent-module-card" href="../../logs_board/logs.php"><span class="ent-module-icon"><svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg></span><div class="ent-module-body"><h3>سجل النشاطات</h3><p>مراقبة وتدقيق كافة العمليات المنفذة على قاعدة البيانات.</p></div></a>
                <?php } ?>
            </section>
            
            <?php
        } else {

            echo '<header id="mainHeader">
                <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
                <p style=" font-size : 15pt; ">الادارة العامة للأمانة القطاع&nbsp&nbsp&nbsp </p>
                <p style=" font-size : 15pt; "> ادارة تكنولوجيا المعلومات&nbsp&nbsp&nbsp&nbsp&nbsp</p></header>';
            echo "<h1 align='center'>رجاء تسجيل الدخول أولا" . " <br><a href='../../index.php' >تسجيل الدخول</a></h1>";
        }
        ?>


        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    <script src="../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

    
    
    
    
    