<div class="container py-5">
    <div class="row">
        <div class="col-lg-5 part1 reveal">
            <div class="item p-3 mb-4">
                <div class="panel-image text-center mb-4">
                    @if (Auth::user()->photo)
                        <img src="{{ asset('storage/' . Auth::user()->photo) }}" class="avatar img-fluid">
                    @else
                        <span
                            class="avatar d-flex justify-content-center align-items-center">{{ strtoupper(mb_substr(Auth::user()->name, 0, 2)) }}</span>
                    @endif

                    <h2 class="fs-4 mt-3 mb-1 nameInfo">{{ Auth::user()->name }}</h2>

                    <div class="email emailInfo">{{ Auth::user()->email }}</div>

                    <div class="d-flex justify-content-center gap-2 flex-wrap mt-3">
                        <span
                            class="stamp {{ Auth::user()->email_verified_at ? 'finished' : 'priced' }}">{{ Auth::user()->email_verified_at ? 'Email verified' : 'Unverified' }}</span>
                        <span
                            class="stamp {{ Auth::user()->is_banned ? 'refused' : 'accepted' }}">{{ Auth::user()->is_banned ? 'Banned' : 'Active' }}</span>
                    </div>
                </div>

                <div class="panel-data">
                    <div class="data d-flex justify-content-between align-items-center">
                        <p class="my-2 head-info">Member since</p>
                        <p class="my-2 date">{{ Auth::user()->created_at->format('Y-m-d') }}</p>
                    </div>
                    <div class="data border-0 border d-flex justify-content-between align-items-center">
                        <p class="mb-0 mt-2 head-info">Status</p>
                        <p class="mb-0 mt-2 status {{ Auth::user()->online ? 'on' : '' }}">
                            {{ Auth::user()->online ? 'Online' : 'Offline' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7 part2">
            <div class="item edit_info mb-4" id="edit">

                <div class="panel-head">
                    <h2 class="ps-3 pt-3 mb-3">Edit profile</h2>
                </div>

                <div class="panel-body p-3">
                    <form id="FormEditInfo" enctype="multipart/form-data" action="">
                        @csrf
                        <div class="form-group mb-4">
                            <label class="form-label" for="Name">Name : </label>
                            <input type="text" class="input form-control" id="Name" name="name"
                                value="{{ auth()->user()->name }}">
                        </div>
                        <p class="alert error-back nameError d-none"></p>

                        <div class="form-group mb-4">
                            <label class="form-label" for="email">Email : </label>
                            <input type="text" class="input form-control" id="email" name="email"
                                value="{{ auth()->user()->email }}">
                        </div>
                        <p class="alert error-back emailError d-none"></p>

                        <div class="form-group mb-4">
                            <label class="form-label" for="email">Gender : </label>
                            <select name="gender" id="Gender" class="form-select">
                                <option value="male" @selected(Auth::user()->gender == 'male')>Male</option>
                                <option value="female" @selected(Auth::user()->gender == 'female')>Female</option>
                            </select>
                        </div>
                        <p class="alert error-back genderError d-none"></p>

                        <div class="form-group mb-4">
                            <label class="form-label" for="email">Profile photo : </label>
                            <input type="file" class="input form-control" name="photo">
                        </div>
                        <p class="alert error-back photoError d-none"></p>

                        <button class="btn">Save changes</button>
                    </form>
                </div>
            </div>

            <div class="item part3">
                <div class="panel-head">
                    <h2 class="ps-3 pt-3 mb-3">Change password</h2>
                </div>

                <div class="panel-body p-3">
                    <form id="FormEditPassword">
                        <div class="form-group mb-4">
                            <label class="form-label" for="password">Password :</label>
                            <div class="password-input">
                                <input type="password" class="input form-control" id="password"
                                    name="current_password">
                                <button type="button" onclick="showPassword(this , 'show')"><i
                                        class="fa-solid fa-eye"></i></button>
                            </div>
                        </div>
                        <p class="alert error-back current_passwordError d-none"></p>

                        <div class="form-group mb-4">
                            <label class="form-label" for="New_password">New password :</label>
                            <div class="password-input">
                                <input type="password" class="input form-control" id="New_password" name="new_password">
                                <button type="button" onclick="showPassword(this , 'show')"><i
                                        class="fa-solid fa-eye"></i></button>
                            </div>
                        </div>
                        <p class="alert error-back new_passwordError d-none"></p>

                        <div class="form-group mb-4">
                            <label class="form-label" for="Confirm_password">Confirm New Password :</label>
                            <div class="password-input">
                                <input type="password" class="input form-control" id="Confirm_password"
                                    name="confirm_password">
                                <button type="button" onclick="showPassword(this , 'show')"><i
                                        class="fa-solid fa-eye"></i></button>
                            </div>
                        </div>
                        <p class="alert error-back confirm_passwordError d-none"></p>

                        <button class="btn btn-success" type="submit">Update password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
