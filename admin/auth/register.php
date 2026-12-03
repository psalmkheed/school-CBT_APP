<?php

require '../../connections/db.php';

$class_populate = $conn->prepare("SELECT class FROM class ORDER BY class ASC");
$class_populate->execute();

$rows = $class_populate->fetchAll(PDO::FETCH_OBJ);

$states_query = $conn->query("SELECT state FROM state_of_origin ORDER BY state ASC");
$states = $states_query->fetchAll(PDO::FETCH_OBJ);

?>

<style>
      /* Premium registration screen — scoped to this form */
      :root {
            --reg-emerald: #087f5b;
            --reg-emerald-dark: #066347;
            --reg-ink: #172b25;
            --reg-muted: #718078;
            --reg-line: #e5ece8;
      }

      .w-full.flex.justify-center.flex-col.p-4.md\:p-6 {
            max-width: 1120px;
            margin: 0 auto;
            padding: 30px 22px !important;
      }

      .w-full.flex.justify-center.flex-col>.flex.items-center.justify-between {
            margin-bottom: 22px;
      }

      .w-full.flex.justify-center.flex-col h3 {
            color: var(--reg-ink) !important;
            letter-spacing: -.035em;
      }

      .w-full.flex.justify-center.flex-col>hr {
            border: 0;
            height: 1px;
            background: var(--reg-line);
            margin: 0 0 24px !important;
      }

      #regForm>div {
            border: 1px solid var(--reg-line) !important;
            border-top: 4px solid var(--reg-emerald) !important;
            border-radius: 22px !important;
            background: #fff !important;
            padding: 30px !important;
            gap: 26px !important;
            box-shadow: 0 18px 55px -34px rgba(15, 45, 32, .32) !important;
      }

      #regForm label {
            color: #53645c !important;
            font-size: 11px !important;
            font-weight: 750 !important;
            letter-spacing: .075em;
            margin-bottom: 3px;
      }

      #regForm input:not([type="file"]),
      #regForm select {
            min-height: 46px;
            border: 1px solid #dfe8e3 !important;
            border-radius: 11px !important;
            background-color: #f8faf9 !important;
            color: #20352c !important;
            transition: border-color .2s, box-shadow .2s, background .2s;
      }

      #regForm input:not([type="file"]):focus,
      #regForm select:focus {
            border-color: var(--reg-emerald) !important;
            background: #fff !important;
            outline: none !important;
            box-shadow: 0 0 0 4px rgba(8, 127, 91, .10) !important;
      }

      #regForm input::placeholder {
            color: #a0ada6 !important;
      }

      #regForm .relative>i:not(.bx-eye):not(.bx-eye-closed) {
            color: var(--reg-emerald) !important;
      }

      #photo_dropzone {
            min-height: 76px;
            border: 1.5px dashed #b9d7c9 !important;
            border-radius: 13px !important;
            background: #f7fbf8 !important;
            transition: .2s ease;
      }

      #photo_dropzone:hover {
            border-color: var(--reg-emerald) !important;
            background: #eff9f3 !important;
      }

      #photo_icon {
            color: var(--reg-emerald) !important;
      }

      #studentOnlyFields {
            padding: 22px !important;
            border: 1px solid #d8eee2 !important;
            border-radius: 16px !important;
            background: linear-gradient(135deg, #f2faf5, #fbfdfb) !important;
      }

      #studentOnlyFields h4 {
            color: var(--reg-ink) !important;
            letter-spacing: .07em;
      }

      #regBtn {
            min-height: 48px;
            border: 0 !important;
            border-radius: 12px !important;
            background: linear-gradient(135deg, #0b8b63, #066347) !important;
            box-shadow: 0 9px 20px -9px rgba(8, 127, 91, .65) !important;
            font-weight: 700 !important;
            letter-spacing: .01em;
      }

      #regBtn:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
      }

      #regBtn:disabled {
            opacity: .65;
            cursor: wait;
            transform: none;
      }

      #regForm .toggle-pw {
            color: #87958d !important;
      }

      #regForm .toggle-pw:hover {
            color: var(--reg-emerald) !important;
      }

      #regForm .grid {
            row-gap: 18px;
      }

      #regForm .fadeIn {
            animation: regFade .35s ease both;
      }

      @keyframes regFade {
            from {
                  opacity: 0;
                  transform: translateY(7px);
            }

            to {
                  opacity: 1;
                  transform: translateY(0);
            }
      }

      @media (max-width: 640px) {
            .w-full.flex.justify-center.flex-col.p-4.md\:p-6 {
                  padding: 20px 12px !important;
            }

            #regForm>div {
                  padding: 19px !important;
                  border-radius: 17px !important;
            }

            #studentOnlyFields {
                  padding: 16px !important;
            }
      }

      @media (prefers-reduced-motion: reduce) {

            #regForm *,
            #regForm *::before,
            #regForm *::after {
                  animation-duration: .01ms !important;
                  transition-duration: .01ms !important;
            }
      }
</style>


<div class="w-full flex justify-center flex-col p-4 md:p-6">
      <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                  <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center">
                        <i class="bx-user-plus text-green-600"></i>
                  </div>
                  <div>
                        <h3 class="text-xl font-bold text-gray-800">Create Account</h3>
                        <p class="text-sm text-gray-400 font-medium">Register a new account in the system.</p>
                  </div>
            </div>
      </div>

      <hr class="border-b border-gray-200 my-4">


      <!-- registration form -->
      <form class="fadeIn lg:w-[100%] w-full " id="regForm">
            <div class="bg-white rounded-2xl shadow-md border-t-4 border-green-500 p-6 flex flex-col gap-5">

                  <!-- Top Section: User Role & Profile Photo -->
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- User Role -->
                        <div class="flex flex-col gap-1.5">
                              <label for="user_role" class="text-xs font-semibold text-gray-500 uppercase">User Role</label>
                              <select name="user_role" id="user_role"
                                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition bg-white">
                                    <option disabled selected value="">Select User Role</option>
                                    <option value="admin">Admin</option>
                                    <option value="staff">Staff</option>
                                    <option value="student">Student</option>
                              </select>
                        </div>

                        <!-- Profile Photo (Always visible right under/next to Role) -->
                        <div id="profilePhotoContainer" class="flex flex-col gap-1.5 fadeIn">
                              <label for="profile_photo" class="text-xs font-semibold text-gray-500 uppercase">
                                    Profile Photo <span class="text-[10px] text-gray-400 lowercase">(Required for ID Card)</span>
                              </label>
                              <div class="relative w-full border-2 border-dashed border-gray-200 rounded-xl px-4 flex-1 min-h-[5rem] hover:border-green-400 hover:bg-green-50/30 transition-all flex flex-col items-center justify-center cursor-pointer overflow-hidden" id="photo_dropzone">
                                    <input type="file" name="profile_photo" id="profile_photo" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                    <div class="flex items-center gap-2 py-2" id="photo_icon_text">
                                          <i class="bx-cloud-upload text-2xl text-gray-300 group-hover:text-green-500" id="photo_icon"></i>
                                          <span class="text-sm font-semibold text-gray-600" id="photo_text">Click to upload</span>
                                    </div>
                                    <img id="photo_preview" src="" class="hidden absolute inset-0 w-full h-full object-cover z-0" alt="Preview">
                              </div>
                        </div>
                  </div>

                  <!-- First & Surname -->
                  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- surname -->
                        <div class="flex flex-col gap-1.5">
                              <label for="surname" class="text-xs font-semibold text-gray-500 uppercase">Surname</label>
                              <div class="relative">
                                    <i class="bx-user text-lg absolute left-3 top-1/2 -translate-y-1/2 text-green-500"></i>
                                    <input type="text" placeholder="Surname" name="surname" id="surname"
                                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition">
                              </div>
                        </div>
                        <!-- first name -->
                        <div class="flex flex-col gap-1.5">
                              <label for="first_name" class="text-xs font-semibold text-gray-500 uppercase">First Name</label>
                              <div class="relative">
                                    <i class="bx-user text-lg absolute left-3 top-1/2 -translate-y-1/2 text-green-500"></i>
                                    <input type="text" placeholder="First name" name="first_name" id="first_name"
                                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition">
                              </div>
                        </div>
                        <!-- other name -->
                        <div class="flex flex-col gap-1.5">
                              <label for="other_name" class="text-xs font-semibold text-gray-500 uppercase">Other Name</label>
                              <div class="relative">
                                    <i class="bx-user text-lg absolute left-3 top-1/2 -translate-y-1/2 text-green-500"></i>
                                    <input type="text" placeholder="Other name (optional)" name="other_name" id="other_name"
                                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition">
                              </div>
                        </div>
                  </div>

                  <!-- Shared Fields: Admission & Passwords -->
                  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex flex-col gap-1.5">
                              <label for="admission_date" class="text-xs font-semibold text-gray-500 uppercase" id="dateLabel">Admission Date</label>
                              <div class="relative">
                                    <input type="date" name="admission_date" id="admission_date"
                                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition">
                              </div>
                        </div>
                        <div class="flex flex-col gap-1.5">
                              <label for="user_id" class="text-xs font-semibold text-gray-500 uppercase" id="userIdLabel">Admission Number</label>
                              <div class="relative">
                                    <i class="bx-at text-lg absolute left-3 top-1/2 -translate-y-1/2 text-green-500"></i>
                                    <input type="text" placeholder="Enter Registration ID" name="user_id" id="user_id"
                                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition">
                              </div>
                        </div>
                        <div class="flex flex-col gap-1.5">
                              <label for="parent_phone" class="text-xs font-semibold text-gray-500 uppercase" id="phoneLabel">Phone Number</label>
                              <div class="relative">
                                    <i class="bx-phone text-lg absolute left-3 top-1/2 -translate-y-1/2 text-green-500"></i>
                                    <input type="text" placeholder="080..." name="parent_phone" id="parent_phone"
                                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition">
                              </div>
                        </div>
                  </div>

                  <!-- Passwords -->
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                              <label for="password" class="text-xs font-semibold text-gray-500 uppercase">Password</label>
                              <div class="relative">
                                    <i class="bx-lock text-lg absolute left-3 top-1/2 -translate-y-1/2 text-green-500"></i>
                                    <input type="password" placeholder="Enter password" name="password" id="password"
                                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pl-9 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition">
                                    <button type="button" class="toggle-pw absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer" data-target="password">
                                          <i class="bx-eye-closed text-lg"></i>
                                    </button>
                              </div>
                        </div>
                        <div class="flex flex-col gap-1.5">
                              <label for="confirm_password" class="text-xs font-semibold text-gray-500 uppercase">Confirm Password</label>
                              <div class="relative">
                                    <i class="bx-lock text-lg absolute left-3 top-1/2 -translate-y-1/2 text-green-500"></i>
                                    <input type="password" placeholder="Confirm password" name="confirm_password" id="confirm_password"
                                          class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pl-9 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition">
                                    <button type="button" class="toggle-pw absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 cursor-pointer" data-target="confirm_password">
                                          <i class="bx-eye-closed text-lg"></i>
                                    </button>
                              </div>
                        </div>
                  </div>

                  <!-- ============================================== -->
                  <!-- STUDENT ONLY SECTION -->
                  <!-- ============================================== -->
                  <div id="studentOnlyFields" class="flex flex-col gap-5 hidden">
                        <!-- Demographics -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                              <div class="flex flex-col gap-1.5">
                                    <label for="gender" class="text-xs font-semibold text-gray-500 uppercase">Gender</label>
                                    <select name="gender" id="gender" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition bg-white student-req">
                                          <option selected disabled value="">Select Gender</option>
                                          <option value="Male">Male</option>
                                          <option value="Female">Female</option>
                                    </select>
                              </div>
                              <div class="flex flex-col gap-1.5">
                                    <label for="date_of_birth" class="text-xs font-semibold text-gray-500 uppercase">Date of Birth</label>
                                    <div class="relative">
                                          <input type="date" name="date_of_birth" id="date_of_birth" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition student-req">
                                    </div>
                              </div>
                              <div class="flex flex-col gap-1.5">
                                    <label for="state_of_origin" class="text-xs font-semibold text-gray-500 uppercase">State of Origin</label>
                                    <div class="relative">
                                          <select name="state_of_origin" id="state_of_origin" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition bg-white student-req">
                                                <option selected disabled value="">Select State</option>
                                                <?php foreach ($states as $state): ?>
                                                      <option value="<?= htmlspecialchars($state->state) ?>"><?= htmlspecialchars($state->state) ?></option>
                                                <?php endforeach; ?>
                                          </select>
                                    </div>
                              </div>
                        </div>

                        <!-- Class & Home Address -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                              <div class="flex flex-col gap-1.5">
                                    <label for="home_address" class="text-xs font-semibold text-gray-500 uppercase">Home Address</label>
                                    <div class="relative">
                                          <i class="bx-map text-lg absolute left-3 top-1/2 -translate-y-1/2 text-green-500"></i>
                                          <input type="text" placeholder="Full residential address" name="home_address" id="home_address"
                                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition student-req">
                                    </div>
                              </div>
                              <div class="flex flex-col gap-1.5">
                                    <label for="class" class="text-xs font-semibold text-gray-500 uppercase">Class</label>
                                    <select name="class" id="class" class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition bg-white student-req">
                                          <option selected value="">Select Class</option>
                                          <?php foreach ($rows as $row): ?>
                                                <option value="<?= $row->class ?>"><?= $row->class ?></option>
                                          <?php endforeach ?>
                                    </select>
                              </div>
                        </div>

                        <!-- Parent Info Extra -->
                        <h4 class="text-xs font-bold text-gray-800 uppercasest mt-2 border-b border-gray-100 pb-2">Parent / Guardian Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                              <div class="flex flex-col gap-1.5">
                                    <label for="parent_name" class="text-xs font-semibold text-gray-500 uppercase">Guardian Name</label>
                                    <div class="relative">
                                          <i class="bx-user text-lg absolute left-3 top-1/2 -translate-y-1/2 text-green-500"></i>
                                          <input type="text" placeholder="Full name" name="parent_name" id="parent_name"
                                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition student-req">
                                    </div>
                              </div>
                              <div class="flex flex-col gap-1.5">
                                    <label for="parent_email" class="text-xs font-semibold text-gray-500 uppercase">Parent Email</label>
                                    <div class="relative">
                                          <i class="bx-envelope text-lg absolute left-3 top-1/2 -translate-y-1/2 text-green-500"></i>
                                          <input type="email" placeholder="Email (optional)" name="parent_email" id="parent_email"
                                                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 pl-9 text-sm focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent transition">
                                    </div>
                              </div>
                        </div>
                  </div>
                  <!-- ============================================== -->

                  <button type="submit" name="register" id="regBtn"
                        class="w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-green-600 text-white rounded-xl hover:bg-green-500 transition-all duration-200 font-semibold text-sm cursor-pointer mt-2">
                        Create Account
                  </button>
            </div>
      </form>
</div>


<script>
      // File Preview
      document.getElementById('profile_photo').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                  const reader = new FileReader();
                  reader.onload = function(e) {
                        $('#photo_icon_text').addClass('hidden');
                        $('#photo_preview').attr('src', e.target.result).removeClass('hidden');
                  }
                  reader.readAsDataURL(file);
            }
      });

      // Role Change Observer
      $("#user_role").on("change", function() {
            if ($(this).val() === 'student') {
                  $("#studentOnlyFields").removeClass('hidden');
                  $(".student-req").prop('required', false);
                  $("#userIdLabel").text("Admission Number");
                  $("#phoneLabel").text("Guardian Phone Number");
                  $("#dateLabel").text("Admission Date");
            } else {
                  $("#studentOnlyFields").addClass('hidden');
                  $(".student-req").prop('required', false);
                  $("#userIdLabel").text($(this).val() === 'staff' ? "Staff Number" : "Admin ID");
                  $("#phoneLabel").text("Your Phone Number");
                  $("#dateLabel").text("Join Date");
            }
      });

      // Register AJAX
      $("#regForm").on("submit", function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                  url: "auth/register_auth.php",
                  method: "POST",
                  dataType: "json",
                  data: formData,
                  processData: false,
                  contentType: false,
                  beforeSend: function() {
                        $("#regBtn").prop("disabled", true).html(`<div class="animate-spin h-6 w-6 border-2 border-gray-300 border-t-transparent rounded-full mx-auto"></div>`);
                  },
                  success: function(data) {
                        if (data.status === "success") {
                              showAlert('success', data.message);
                              $("#regForm")[0].reset();
                              // Reset Image Preview as well
                              $('#photo_icon_text').removeClass('hidden');
                              $('#photo_preview').addClass('hidden').attr('src', '');
                        } else {
                              showAlert('error', data.message);
                        }
                  },
                  error: function() {
                        showAlert('error', 'Network error. Try again.');
                  },
                  complete: function() {
                        $("#regBtn").prop("disabled", false).text("Create Account");
                  }
            });
      });


      // Toggle password visibility
      document.querySelectorAll('.toggle-pw').forEach(btn => {
            btn.addEventListener('click', () => {
                  const input = document.getElementById(btn.dataset.target);
                  const icon = btn.querySelector('i');
                  if (input.type === 'password') {
                        input.type = 'text';
                        icon.className = 'bx-eye text-lg';
                  } else {
                        input.type = 'password';
                        icon.className = 'bx-eye-closed text-lg';
                  }
            });
      });
</script>