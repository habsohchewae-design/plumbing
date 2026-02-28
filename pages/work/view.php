<script src="pages/work/view.js"></script>

<button class="btn btn-success" id="btnAdd">เพิ่มงานใหม่</button>

<!-- ตาราง -->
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
    <tbody id="tbody_user">
        
    </tbody>
</table>
<div class="modal fade" id="workModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">เพิ่มงานใหม่</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- Modal body -->
            <div class="modal-body">
                <!-- แบบฟอร์มบันทึกงาน-->
                <form class="row g-3">
                    <input type="hidden" id="work_id">
                    <div class="col-md-6">
                        <label class="form-label">ชื่องาน</label>
                        <input type="text" id="work_name" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">วันที่บันทึก</label>
                        <input type="date" id="work_date" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">รายละเอียดงาน</label>
                        <input type="text" id="work_detail" class="form-control">
                    </div>
                    <div class="col-md-12">
                        <label class="form-label">สถานะงาน</label>
        
                        <select name="" id="work_status" class="form-select">
                            <option value="รอดำเนินการ">รอดำเนินการ</option>
                            <option value="กำลังดำเนินการ">กำลังดำเนินการ</option>
                            <option value="เสร็จสิ้น">เสร็จสิ้น</option>
                        </select>
                    </div>
                </form>
            </div>

            <!-- Modal footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">ปิด</button>
                <button type="button" class="btn btn-success" id="btnSave">บันทึก</button>
            </div>

        </div>
    </div>
</div>