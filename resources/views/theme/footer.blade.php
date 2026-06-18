<!-- Footer -->
<style>
    .float{
	/* position:fixed;
	width:60px;
	height:60px;
	bottom:40px; */
	right:140px;
	/*border-radius:50px;*/
	/*text-align:center;*/
 /* font-size:30px;*/
	/*box-shadow: 2px 2px 3px #999;*/
  opacity: 70%;
}

.my-float{
	margin-top:16px;
}
@media only screen and (max-width: 768px) {
  /* CSS for tablets and smaller screens */
  .content-footer{
      display:none;
  }
}

@media only screen and (max-width: 480px) {
  /* CSS for mobile devices */
  .content-footer  {
      display:none;
  }
}
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>


function printDiv(divName) {

    $("#p_header").show();
    $(".action").hide();

    var printContents = document.getElementById(divName).innerHTML;
    var originalContents = document.body.innerHTML;

    document.body.innerHTML = printContents;
    window.print();

    document.body.innerHTML = originalContents;
    location.reload(); // reload back
}


function ExportToExcel(type, fn, dl) {

    var elt = document.getElementById('table');

    var wb = XLSX.utils.table_to_book(elt, { sheet: "sheet1" });

    return dl ?
        XLSX.write(wb, { bookType: type, bookSST: true, type: 'base64' }) :
        XLSX.writeFile(wb, fn || ('report.' + (type || 'xlsx')));
}

function toggleActionClass(checkbox, className) {

    if (checkbox.checked) {
        $('.' + className).hide();
    } else {
        $('.' + className).show();
    }

}

</script>
<script>


$(document).on('click', '.deleteBtn', function(){

    let id = $(this).data('id');
    let url = $(this).data('url');
    let row = $(this).closest('tr');

    Swal.fire({
        title: "Are you sure?",
        text: "This action cannot be undone!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        confirmButtonText: "Yes, Delete it!"
    }).then((result) => {

        if(result.isConfirmed){

            $.ajax({
                url: url,
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },

                success: function(res){

                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: res.message,
                        timer: 1200,
                        showConfirmButton: false
                    });

                    // 🔥 REMOVE ROW (NO RELOAD)
                    row.fadeOut(300, function(){
                        $(this).remove();
                    });

                },

                error: function(){
                    Swal.fire('Error', 'Delete failed!', 'error');
                }

            });

        }

    });

});
</script>

<footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl">
                <div
                  class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                  <div class="text-body">
                    ©
                    <script>
                      document.write(new Date().getFullYear());
                    </script>
                    , made with ❤️ by <a href="https://megworldtech.com/" target="_blank" class="footer-link">Meg World Technologies</a>
                  </div>
                  <div class="d-none d-lg-inline-block">

                    <a
                      href="#"
                      target="_blank"
                      class="footer-link me-4"
                      >Documentation</a
                    >

                    <a href="#" target="_blank" class="footer-link d-none d-sm-inline-block"
                      >Support</a
                    >
                  </div>
                </div>
              </div>
            </footer>


<!-- / Footer -->
