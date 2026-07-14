<div class="container py-4">
    <h1 class="mb-4">My Profile</h1>

    <div class="row g-4">
        <div class="col-lg-3">
            <div class="card p-3 text-center">
                <img src="<?= getAvatarUrl($user) ?>" alt="Profile" class="rounded-circle mx-auto"
                    style="width: 120px; height: 120px; object-fit: cover;">
                <h5 class="mt-3"><?= htmlspecialchars($user['fullname']) ?></h5>
                <p class="text-muted small">@<?= htmlspecialchars($user['username']) ?></p>
                <hr>
                <div class="d-grid gap-2">
                    <a href="/profile" class="btn btn-outline-primary btn-sm active">Profile</a>
                    <a href="/orders" class="btn btn-outline-secondary btn-sm">My Orders</a>
                    <a href="/wishlist" class="btn btn-outline-secondary btn-sm">Wishlist</a>
                    <a href="/auth/logout" class="btn btn-outline-danger btn-sm">Logout</a>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Personal Information</h5>

                <form id="profileForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="fullname" class="form-control"
                                value="<?= htmlspecialchars($user['fullname']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>"
                                disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>"
                                disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control"
                                value="<?= htmlspecialchars($user['phone']) ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="male" <?= $user['gender'] == 'male' ? 'selected' : '' ?>>Male</option>
                                <option value="female" <?= $user['gender'] == 'female' ? 'selected' : '' ?>>Female
                                </option>
                                <option value="other" <?= $user['gender'] == 'other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Birth Date</label>
                            <input type="date" name="birth_date" class="form-control"
                                value="<?= $user['birth_date'] ?>">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card p-4 mt-3">
                <h5 class="fw-bold mb-3">Change Password</h5>
                <form id="passwordForm">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-outline-primary">Change Password</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('profileForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('/profile/update', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Success!', data.message, 'success');
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
    });

    document.getElementById('passwordForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('/profile/change-password', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    Swal.fire('Success!', data.message, 'success');
                    this.reset();
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
    });
</script>