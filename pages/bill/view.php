<button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal"> <i class="fas fa-plus"></i>
    เพิ่มงานใหม่</button><!-- ปุ่มเพิ่ม -->

<!-- ตารางงาน -->
<table class="table table-striped table-hover">
    <!-- ส่วนหัว -->
    <thead>
        <tr>
            <th>#</th>
            <th>ชื่องาน</th>
            <th>วันที่บันทึก</th>
            <th>สถานะงาน</th>
            <th>การจัดการ</th>
        </tr>
    </thead>
    <!-- ส่วนตัว -->
    <tbody>
        <tr>
            <td>1</td>
            <td>จัดทำรายงานประชุม</td>
            <td>20/11/2025</td>
            <td>กำลังดำเนินการ</td>
            <td>
                <button class="btn btn-sm btn-warning">แก้ไข</button>
                <button class="btn btn-sm btn-danger">ลบ</button>
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td>เตรียมสไลด์นำเสนอ</td>
            <td>04/11/2025</td>
            <td>เสร็จสิ้น</td>
            <td>
                <button class="btn btn-sm btn-warning">แก้ไข</button>
                <button class="btn btn-sm btn-danger">ลบ</button>
            </td>
        </tr>
        <tr>
            <td>3</td>
            <td>ประชุมการทำโครงการ</td>
            <td>10/11/2025</td>
            <td>รอดำเนินการ</td>
            <td>
                <button class="btn btn-sm btn-warning">แก้ไข</button>
                <button class="btn btn-sm btn-danger">ลบ</button>
            </td>
        </tr>
    </tbody>
</table>

<div class="modal fade" id="addUserModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">เพิ่มงานใหม่</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <!-- แบบฟอร์มบันทึกงาน -->
                <form class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">ชื่องาน</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">รายละเอียดงาน</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">สถานะงาน</label>
                        <input type="text" class="form-control">
                    </div>
                </form>
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ปิด</button>
                <button type="button" class="btn btn-success">บันทึก</button>
            </div>

        </div>
    </div>
</div>