</div><!-- /.admin-content -->
</div><!-- /.admin-main -->


<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar(){
  document.getElementById('adminSidebar').classList.toggle('open');
</div><!-- /.admin-content -->
</div><!-- /.admin-main -->

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar(){
  document.getElementById('adminSidebar').classList.toggle('open');
}
function toggleProfileDropdown(){
  document.getElementById('profileDropdown').classList.toggle('show');
}
document.addEventListener('click', function(e){
  if (!e.target.closest('.topbar-profile') && !e.target.closest('.profile-dropdown')){
    document.getElementById('profileDropdown').classList.remove('show');
  }
});
// Auto-dismiss flash
setTimeout(function(){ var f=document.querySelector('.flash'); if(f) f.style.display='none'; }, 4000);
</script>
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js"></script>
<script>
// Global basic init — only runs if .tinymce exists AND .tinymce-editor does NOT
// (page_edit.php handles .tinymce-editor with its own richer config via $extra_js)
if (document.querySelector('.tinymce') && !document.querySelector('.tinymce-editor')) {
  tinymce.init({
    selector: '.tinymce',
    height: 300,
    menubar: false,
    plugins: 'lists',
    toolbar: 'undo redo | bold italic underline | bullist numlist | alignleft aligncenter alignright | removeformat',
    promotion: false,
    branding: false
  });
}
</script>
<?php if (isset($extra_js)) echo $extra_js; ?>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
</body>
</html>
