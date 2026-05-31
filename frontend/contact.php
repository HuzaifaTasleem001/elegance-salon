<?php
include 'header.php';
?>

<!-- Hero Start -->
<div class="container-fluid bg-light page-header py-5 mb-5">
    <div class="container text-center py-5">
        <h1 class="display-1 animated slideInLeft">Contact</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center animated slideInLeft mb-0">
                <li class="breadcrumb-item"><a class="text-primary" href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a class="text-primary" href="#">Pages</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Hero End -->

<!-- Contact Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center wow fadeIn" data-wow-delay="0.1s">
            <h1 class="font-dancing-script text-primary">Contact</h1>
            <h1 class="mb-5">Have Any Query? Contact Us</h1>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-7">
                <p class="text-center mb-4">Feel free to contact us using the form below.</p>

                <div class="wow fadeIn" data-wow-delay="0.3s">
                    <form id="contactForm" method="POST">

                        <!-- ✅ NEW Web3Forms Access Key -->
                        <input type="hidden" name="access_key" value="3ae0fc2b-b263-4688-ab1e-77df1559b250">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                                    <label>Your Name</label>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                                    <label>Your Email</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="subject" placeholder="Subject" required>
                                    <label>Subject</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" name="message" style="height: 150px" required></textarea>
                                    <label>Message</label>
                                </div>
                            </div>

                            <div class="col-12">
                                <button id="submitBtn" class="btn btn-primary w-100 py-3 ms-0" type="submit">
                                    SEND MESSAGE
                                </button>
                            </div>

                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

<!-- ✅ SUCCESS MODAL -->
<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center p-4">
      <div class="modal-body">
        <h3 class="text-success mb-3">✅ Message Sent Successfully</h3>
        <p>Thank you! We will contact you soon.</p>
        <button id="modalOkBtn" class="btn btn-primary mt-2">OK</button>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- ✅ FINAL AJAX + MODAL + RELOAD SYSTEM -->
<script>
document.getElementById("contactForm").addEventListener("submit", function (e) {
    e.preventDefault(); // ✅ Stop reload

    let form = this;
    let formData = new FormData(form);
    let btn = document.getElementById("submitBtn");

    btn.disabled = true;
    btn.innerText = "Sending...";

    // ✅ 1) Web3Forms Send (With new API key)
    fetch("https://api.web3forms.com/submit", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {

            // ✅ 2) Backend Save Parallel
            fetch("../backend/save_contact.php", {
                method: "POST",
                body: formData
            });

            // ✅ 3) Success Modal Show
            var modalEl = document.getElementById('successModal');
            var myModal = new bootstrap.Modal(modalEl);
            myModal.show();

            // ✅ 4) OK → Reload Page
            document.getElementById("modalOkBtn").onclick = function () {
                myModal.hide();
                window.location.reload();
            };

            form.reset();
        } else {
            alert("❌ Message Failed. Try Again.");
            btn.disabled = false;
            btn.innerText = "SEND MESSAGE";
        }
    })
    .catch(error => {
        alert("❌ Network Error!");
        btn.disabled = false;
        btn.innerText = "SEND MESSAGE";
        console.error(error);
    });
});
</script>

<?php
include 'footer.php';
?>