<section class="content">
    <div class="container-fluid">
        <div class="pcms-dashboard-hero">
            <div class="pcms-dashboard-copy">
                <p class="pcms-dashboard-eyebrow">Operations overview</p>
                <h1>Welcome back, <span><?= html_escape($this->session->userdata('fullname')) ?></span></h1>
                <p>Your workspace for material requests, approvals, and operational history.</p>
            </div>
            <div class="pcms-dashboard-orbit" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

        <div class="row pcms-dashboard-cards">
            <div class="col-lg-4 col-md-6">
                <div class="info-box">
                    <span class="info-box-icon pcms-info-icon"><i class="fas fa-layer-group"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Department</span>
                        <span class="info-box-number"><?= html_escape($this->session->userdata('role')) ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="info-box">
                    <span class="info-box-icon pcms-info-icon"><i class="fas fa-user-check"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Signed in as</span>
                        <span class="info-box-number"><?= html_escape($this->session->userdata('username')) ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="info-box">
                    <span class="info-box-icon pcms-info-icon"><i class="fas fa-exchange-alt"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Workflow</span>
                        <span class="info-box-number">Request to approval</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
