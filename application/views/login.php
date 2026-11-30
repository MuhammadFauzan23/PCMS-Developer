<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?= $title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/pcms-futuristic.css') ?>">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.8/dist/sweetalert2.all.min.js"></script>
</head>

<body class="pcms-login-page">
    <main class="login-shell">
        <section class="login-intro">
            <div class="login-brand">PCMS <span> / OPERATIONS</span></div>
            <div class="login-intro-copy">
                <div class="login-eyebrow">Production control system</div>
                <h1>Material flow.<br><span>In control.</span></h1>
                <p>Manage material requests, approvals, and operational history from one connected workspace.</p>
            </div>
            <ul class="login-feature-list" aria-label="System capabilities">
                <li>Request tracking</li>
                <li>Approval workflow</li>
                <li>Live history</li>
            </ul>
        </section>

        <section class="login-panel">
            <div class="login-panel-heading">
                <p class="login-label">Secure access</p>
                <h2>Welcome back</h2>
                <p>Sign in to continue to your workspace.</p>
            </div>
            <form action="<?php echo base_url('index.php/Auth/proses_login') ?>" method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" class="form-control" value="<?= set_value('username') ?>" name="username" placeholder="Enter your username" autocomplete="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" class="form-control" name="password" placeholder="Enter your password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="login-submit">Log in <span aria-hidden="true">&rarr;</span></button>
            </form>
            <p class="login-footnote">PCMS · Production &amp; Material Control System</p>
        </section>
    </main>
</body>
<script>
    <?php $pesan = $this->session->flashdata('pesan') ?>
    $(function() {
        <?php if ($pesan) { ?>
            <?php if ($pesan['stts'] != true) { ?>
                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: 'Terjadi Kesalahan!',
                    text: '<?= $pesan['msg'] ?>',
                    timer: 1500,
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    showConfirmButton: false,
                })
            <?php } else { ?>
                Swal.fire({
                    position: 'center',
                    icon: 'success',
                    title: 'Proses berhasil!',
                    text: '<?= $pesan['msg'] ?>',
                    timer: 1500,
                    showClass: {
                        popup: 'animate__animated animate__fadeInUp'
                    },
                    showConfirmButton: false,
                })
        <?php }
        } ?>
    });
</script>

</html>