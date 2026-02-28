$(document).ready(function () {
    // =================== ดึงข้อมูลมาแสดง ==================
    select_work();//ตั้งชือฟังก์ชันในการดึง user
    function select_work() {//ตั้งชือฟังก์ชันในการดึง user
        var html ="";
        const params = new URLSearchParams(window.location.search);
const search = params.get('search') ?? "";
console.log(search);
        $.ajax({
            type: "post",
            url: "pages/work/action.php",//ส่งไปที่หน้าฐานข้อมูล user
            data: {
                fn: "select_work",//ส่งไปที่หน้าฐานข้อมูล user
                search: search
            },
            dataType: "json",
            success: function (response) {
                let index = 1;
                $.each(response.data, function (i, user) {
                    html += `
                        <tr>
                            <td>${index++}</td>
                            <td>${user.work_name}</td>
                            <td>${user.work_date}</td>
                            <td>${user.work_status}</td>
                            <td>
                                <button class="btn btn-sm btn-warning edit" data-id="${user.work_id}">แก้ไข</button>
                                <button class="btn btn-sm btn-danger delete" data-id="${user.work_id}">ลบ</button>
                            </td>
                        </tr>
                    `;
                });

                $("#tbody_user").html(html);
            }

        });
    }

    //================== ปุ่มเพิ่ม ==========================

    $("#btnAdd").click(function () {
        $("#work_id").val(""); //กล่องid แก้
        $("#work_name").val(""); //กล่องเพิ่มงาน
        $("#work_date").val(""); //กล่องเพิ่มวันที่
        $("#work_detail").val(""); //กล่องเพิ่มวันที่
        $("#work_status").val("");// กล่องสถานะงาน

        $("#workModal").modal("show");//โชว์ modal
    });

    //================== ปุ่มแก้ไข ==========================

    $(document).on("click", ".edit", function () {
        let work_id = $(this).data("id");

        $.ajax({
            type: "post",
            url: "pages/work/action.php",
            data: {
                fn: "get_work",
                work_id: work_id
            },
            dataType: "json",
            success: function (res) {
                $("#work_id").val(res.data.work_id);//แก้
                $("#work_name").val(res.data.work_name);//
                $("#work_date").val(res.data.work_date);//
                $("#work_detail").val(res.data.work_detail);//
                $("#work_status").val(res.data.work_status); //
                $("#workModal").modal("show"); // workModal
            }
        });
    });

    //========================= ปุ่มบันทึก =====================

    $("#btnSave").click(function () {

        let work_id = $("#work_id").val();
        let fn = work_id ? "update_work" : "insert_work";//ฟังก็ชัน แก้ไข และเพิ่ม

        $.ajax({
            type: "post",
            url: "pages/work/action.php",
            data: {
                fn: fn,
                work_id: work_id, //ส่ง user_id ไปบันทึก แก้
                work_name: $("#work_name").val(),//ส่ง ser_name ไปบันทึก
                work_date: $("#work_date").val(), //ส่ง user_address ไปบันทึก
                work_detail: $("#work_detail").val(), //ส่ง user_address ไปบันทึก
                work_status: $("#work_status").val() //ส่ง user_phone ไปบันทึก
               
                
            },
            dataType: "json",
            success: function (res) {
                if (res.status === "success") {
                    $("#workModal").modal("hide"); //=WorkModal
                    alert("บันทึกสำเร็จ");//แจ้งเตือนว่าบันทึกสำเร็จ
                    Window.location.href = "?page=work";
                } else {
                    alert(res.message);
                }
            }
        });
    });

    //================= ปุ่มลบ ===================================

    $(document).on("click", ".delete", function () {
        let work_id = $(this).data("id");

        if (!confirm("ยืนยันการลบข้อมูล ?")) return;

        $.ajax({
            type: "post",
            url: "pages/work/action.php",
            data: {
                fn: "delete_work",
                work_id: work_id 
            },
            dataType: "json",
            success: function (res) {
                if (res.status === "success") {
                    select_work();
                } else {
                    alert(res.message);
                }
            }
        });
    });

});