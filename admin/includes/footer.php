</div>
<!-- End Content -->

</div>
<!-- End Main -->

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables CSS -->
<link rel="stylesheet"
href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<!-- Initialize DataTables -->

<script>
$(document).ready(function(){

    if($('#dataTable').length){

        $('#dataTable').DataTable({

            responsive: true,
            autoWidth: false,
            pageLength: 10,

            lengthMenu: [
                [10,25,50,100],
                [10,25,50,100]
            ],

            order: []

        });

    }

});
</script>
<!-- Bike Image Preview -->
<script>

let selectedFiles = [];

const imageInput = document.getElementById("bikeImages");

if(imageInput){

    imageInput.addEventListener("change", function(){

        for(const file of this.files){

            selectedFiles.push(file);

        }

        const dt = new DataTransfer();

        selectedFiles.forEach(file => dt.items.add(file));

        imageInput.files = dt.files;

        renderPreview();

    });

}

function renderPreview(){

    const container = document.getElementById("previewContainer");

    if(!container) return;

    container.innerHTML = "";

    selectedFiles.forEach((file,index)=>{

        const reader = new FileReader();

        reader.onload = function(e){

            container.innerHTML += `
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm">

                    <img
                        src="${e.target.result}"
                        class="card-img-top"
                        style="height:180px;object-fit:cover;">

                    <div class="card-body text-center">

                        <small>${file.name}</small>

                        <br><br>

                        <button
                            type="button"
                            class="btn btn-danger btn-sm"
                            onclick="removeImage(${index})">

                            Remove

                        </button>

                    </div>

                </div>
            </div>`;
        };

        reader.readAsDataURL(file);

    });

}

function removeImage(index){

    selectedFiles.splice(index,1);

    const dt = new DataTransfer();

    selectedFiles.forEach(file => dt.items.add(file));

    imageInput.files = dt.files;

    renderPreview();

}

</script>

<script>
const menuToggle = document.getElementById("menuToggle");
const sidebar = document.getElementById("sidebar");

if (menuToggle && sidebar) {
    menuToggle.addEventListener("click", function () {
        sidebar.classList.toggle("show");
    });
}
</script></body>
</html>