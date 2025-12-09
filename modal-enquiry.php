<div class="modal fade" id="enquiryModal" tabindex="-1" role="dialog" aria-labelledby="enquiryLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="enquiryLabel">Send Enquiry</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="font-size:32px;">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="contact-form-box1 m-0 p-0 border-0">

                    <form id="popupForm" method="post">
                        <div class="input-box">
                            <input type="text" name="name" placeholder="Your Name" value="<?= $name ?>">
                            <span class="error"><?= $nameErr ?></span>
                            <div class="icon"><i class="fa fa-user"></i></div>
                        </div>

                        <div class="input-box">
                            <input type="email" name="email" placeholder="Email Address" value="<?= $email ?>">
                            <span class="error"><?= $emailErr ?></span>
                            <div class="icon"><i class="fa fa-envelope"></i></div>
                        </div>

                        <div class="input-box">
                            <input type="text" name="phone" placeholder="Phone" value="<?= $phone ?>">
                            <span class="error"><?= $phoneErr ?></span>
                            <div class="icon"><i class="fa fa-phone"></i></div>
                        </div>

                        <div class="input-box">
                            <input type="text" name="subject" id="subjectField" readonly value="<?= $subject ?>">
                            <span class="error"><?= $subjectErr ?></span>
                            <div class="icon"><i class="fa fa-cog"></i></div>
                        </div>

                        <div class="input-box">
                            <textarea name="message" placeholder="Enter your message..."><?= $message ?></textarea>
                            <span class="error"><?= $messageErr ?></span>
                            <div class="icon"><i class="fa fa-text-width"></i></div>
                        </div>


                        <div class="button-box d-flex justify-content-center">
                            <div class="d-flex align-items-center">
                                <button class="btn-one" type="submit" data-loading-text="Please wait...">
                                    <span class="round"></span>
                                    <span class="txt">Send Message</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>