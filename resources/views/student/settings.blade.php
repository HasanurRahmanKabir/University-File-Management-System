@extends('layouts.student')

@section('title', 'Account Settings — Student FMS')
@section('page-title', 'Account Settings')
@section('breadcrumb', 'Account Settings')

@section('content')
<div class="p-hero">
    <div><div class="p-hero-h">Account Settings</div><div class="p-hero-sub">Update your personal details and password</div></div>
    <a href="{{ route('student.profile') }}" class="btn-primary" style="background: var(--bg-muted); color: var(--tx-h); box-shadow: none; border: 1px solid var(--bd-lt);"><i class="fas fa-arrow-left"></i> Back to Profile</a>
</div>

<div class="d-card" style="animation-delay:.05s; max-width: 900px; margin: 0 auto 30px;">
    <!-- Cover Background -->
    <div style="height: 120px; background: linear-gradient(135deg, rgba(37,99,235,0.1), rgba(59,130,246,0.15)); position: relative; border-bottom: 1px solid var(--bd-lt); border-top-left-radius: var(--r-lg); border-top-right-radius: var(--r-lg);">
    </div>
    
    <div class="profile-hdr-wrapper">
        @php
            $name = $user->name ?? 'Student';
            $words = array_filter(explode(' ', trim($name)));
            $initials = strtoupper(substr(array_shift($words), 0, 1));
            if (!empty($words)) {
                $initials .= strtoupper(substr(array_shift($words), 0, 1));
            }
        @endphp
        <div class="profile-hdr-flex">
            <div class="profile-avatar-circle" style="overflow: hidden;">
                @if($user->profile_image)
                    <img src="{{ asset('storage/' . $user->profile_image) }}" alt="Profile Picture" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    {{ $initials }}
                @endif
            </div>
            <div class="profile-name-block">
                <h3 style="margin: 0 0 6px; color: var(--tx-h); font-weight: 800; font-size: 1.5rem; letter-spacing: -0.5px;">Update Account</h3>
                <p style="margin: 0; color: var(--tx-m); font-size: 0.95rem;">Manage your personal information and security preferences.</p>
            </div>
        </div>
    </div>

    <form action="{{ route('student.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="d-card-body" style="padding: 30px;">
            <!-- Profile Picture Section -->
            <div style="background: var(--bg-card); border: 1px solid var(--bd-lt); border-radius: var(--r-md); padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; border-bottom: 1px solid var(--bd-lt); padding-bottom: 15px; margin-bottom: 24px;">
                    <h6 style="color: var(--tx-h); font-weight: 700; margin: 0; font-size: 1.05rem; display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-camera" style="color: var(--primary);"></i> Profile Picture
                    </h6>
                    @if($user->profile_image)
                        <button type="button" onclick="document.getElementById('remove_image_input').value='1'; this.innerHTML='<i class=\'fas fa-times-circle\'></i> Marked for removal'; this.style.opacity='0.6'; this.disabled=true; this.style.pointerEvents='none';" class="btn" style="color: var(--danger); font-size: 0.8rem; font-weight: 700; border: 1px solid rgba(220,38,38,0.2); background: rgba(220,38,38,0.05); padding: 6px 12px; border-radius: var(--r-sm); transition: all 0.2s;">
                            <i class="fas fa-trash-alt"></i> Remove Picture
                        </button>
                    @endif
                </div>
                
                <input type="hidden" name="remove_image" id="remove_image_input" value="0">
                
                <div class="row g-4">
                    <div class="col-md-12">
                        <label style="display: block; font-size: 0.8rem; color: var(--tx-m); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Upload New Picture</label>
                        <div style="position: relative;">
                            <input type="file" name="profile_image" class="form-control responsive-file-input" accept="image/*">
                        </div>
                        <small style="color: var(--tx-s); font-size: 0.75rem; margin-top: 6px; display: block;"><i class="fas fa-info-circle"></i> Recommended size: 200x200px. Max size: 2MB. Formats: JPG, PNG, GIF.</small>
                    </div>
                </div>
            </div>

            <!-- Personal Information Section -->
            <div style="background: var(--bg-card); border: 1px solid var(--bd-lt); border-radius: var(--r-md); padding: 25px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
                <h6 style="color: var(--tx-h); font-weight: 700; margin-bottom: 24px; font-size: 1.05rem; display: flex; align-items: center; gap: 8px; border-bottom: 1px solid var(--bd-lt); padding-bottom: 15px;">
                    <i class="fas fa-user-edit" style="color: var(--primary);"></i> Personal Information
                </h6>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <label style="display: block; font-size: 0.8rem; color: var(--tx-m); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Full Name <span style="color:var(--danger)">*</span></label>
                        <div style="position: relative;">
                            <i class="fas fa-user" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--tx-s);"></i>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" maxlength="255" required 
                                   style="border-radius: var(--r-sm); border: 1px solid var(--bd-lt); padding: 12px 15px 12px 42px; font-size: 0.95rem; color: var(--tx-h); background: #f8fafc; transition: all 0.2s;">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label style="display: block; font-size: 0.8rem; color: var(--tx-m); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Email Address <span style="color:var(--danger)">*</span></label>
                        <div style="position: relative;">
                            <i class="fas fa-envelope" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--tx-s);"></i>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" maxlength="255" required 
                                   style="border-radius: var(--r-sm); border: 1px solid var(--bd-lt); padding: 12px 15px 12px 42px; font-size: 0.95rem; color: var(--tx-h); background: #f8fafc; transition: all 0.2s;">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label style="display: block; font-size: 0.8rem; color: var(--tx-m); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Contact Number</label>
                        <div style="position: relative;">
                            <i class="fas fa-phone-alt" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--tx-s);"></i>
                            <input type="tel" name="contact_number" class="form-control phone-validate" value="{{ old('contact_number', $user->contact_number) }}" placeholder="e.g. +880 1XXX-XXXXXX"
                                   pattern="[+]?[0-9\s\-\(\)]{7,20}" maxlength="20" title="Only digits, +, -, (), and spaces are allowed (7-20 characters)"
                                   style="border-radius: var(--r-sm); border: 1px solid var(--bd-lt); padding: 12px 15px 12px 42px; font-size: 0.95rem; color: var(--tx-h); background: #f8fafc; transition: all 0.2s;">
                        </div>
                        <small class="text-danger phone-error-msg" style="display:none; font-size:0.78rem; margin-top:4px;"></small>
                    </div>
                    <div class="col-md-6">
                        <label style="display: block; font-size: 0.8rem; color: var(--tx-m); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Student ID</label>
                        <div style="position: relative;">
                            <i class="fas fa-id-badge" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--tx-s);"></i>
                            <input type="text" class="form-control" value="{{ $user->student_id ?? 'N/A' }}" disabled 
                                   style="border-radius: var(--r-sm); border: 1px dashed var(--bd); padding: 12px 15px 12px 42px; font-size: 0.95rem; color: var(--tx-m); background: #f1f5f9; cursor: not-allowed;">
                        </div>
                        <small style="color: var(--tx-s); font-size: 0.75rem; margin-top: 6px; display: block;"><i class="fas fa-info-circle"></i> Student ID can only be updated by Admin.</small>
                    </div>
                </div>
            </div>

            <!-- Security Section -->
            <div style="background: var(--bg-card); border: 1px solid var(--bd-lt); border-radius: var(--r-md); padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
                <h6 style="color: var(--tx-h); font-weight: 700; margin-bottom: 24px; font-size: 1.05rem; display: flex; align-items: center; gap: 8px; border-bottom: 1px solid var(--bd-lt); padding-bottom: 15px;">
                    <i class="fas fa-shield-alt" style="color: var(--primary);"></i> Security & Password
                </h6>
                
                <div class="row g-4">
                    <div class="col-md-12">
                        <label style="display: block; font-size: 0.8rem; color: var(--tx-m); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Current Password</label>
                        <div style="position: relative;">
                            <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--tx-s);"></i>
                            <input type="password" name="current_password" class="form-control" placeholder="Enter current password to make changes" minlength="8" maxlength="255" 
                                   style="border-radius: var(--r-sm); border: 1px solid var(--bd-lt); padding: 12px 42px 12px 42px; font-size: 0.95rem; color: var(--tx-h); background: #f8fafc; transition: all 0.2s;">
                            <i class="fas fa-eye toggle-pwd" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--tx-s);"></i>
                        </div>
                        <small style="color: var(--tx-s); font-size: 0.75rem; margin-top: 6px; display: block;"><i class="fas fa-info-circle"></i> Leave blank if you don't want to change your password.</small>
                    </div>
                    <div class="col-md-6">
                        <label style="display: block; font-size: 0.8rem; color: var(--tx-m); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">New Password</label>
                        <div style="position: relative;">
                            <i class="fas fa-key" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--tx-s);"></i>
                            <input type="password" name="password" class="form-control" placeholder="Enter new password" minlength="8" maxlength="255" 
                                   style="border-radius: var(--r-sm); border: 1px solid var(--bd-lt); padding: 12px 42px 12px 42px; font-size: 0.95rem; color: var(--tx-h); background: #f8fafc; transition: all 0.2s;">
                            <i class="fas fa-eye toggle-pwd" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--tx-s);"></i>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label style="display: block; font-size: 0.8rem; color: var(--tx-m); font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">Confirm New Password</label>
                        <div style="position: relative;">
                            <i class="fas fa-check-double" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: var(--tx-s);"></i>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Re-type new password" minlength="8" maxlength="255" 
                                   style="border-radius: var(--r-sm); border: 1px solid var(--bd-lt); padding: 12px 42px 12px 42px; font-size: 0.95rem; color: var(--tx-h); background: #f8fafc; transition: all 0.2s;">
                            <i class="fas fa-eye toggle-pwd" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--tx-s);"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="settings-footer">
            <a href="{{ route('student.profile') }}" class="btn settings-btn-cancel"><i class="fas fa-times" style="margin-right: 6px;"></i> Cancel</a>
            <button type="submit" class="btn-primary settings-btn-save"><i class="fas fa-save" style="margin-right: 8px;"></i> Save Changes</button>
        </div>
    </form>
</div>

<style>
    /* Add focus styling for inputs to match premium theme */
    .form-control:focus {
        border-color: var(--primary) !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15) !important;
        outline: none !important;
    }
    
    /* Responsive File Input Styling */
    .responsive-file-input {
        border-radius: var(--r-sm); 
        border: 1px solid var(--bd-lt); 
        padding: 10px 15px; 
        font-size: 0.95rem; 
        color: var(--tx-h); 
        background: #f8fafc; 
        transition: all 0.2s; 
        width: 100%;
        cursor: pointer;
    }
    .responsive-file-input::file-selector-button {
        padding: 6px 12px;
        margin-right: 12px;
        margin-left: 0;
        border: 1px solid #cbd5e1;
        background: #fff;
        border-radius: 4px;
        color: #475569;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }
    .responsive-file-input::file-selector-button:hover {
        background: #f1f5f9;
        color: var(--tx-h);
    }
    
    .settings-footer {
        padding: 24px 30px;
        background: rgba(248,250,252,0.8);
        border-top: 1px solid var(--bd-lt);
        display: flex;
        justify-content: flex-end;
        gap: 15px;
        border-bottom-left-radius: var(--r-lg);
        border-bottom-right-radius: var(--r-lg);
    }
    .settings-btn-cancel {
        padding: 12px 24px;
        border-radius: var(--r-sm);
        font-size: 0.9rem;
        font-weight: 700;
        color: #4b5563;
        background: #f3f4f6;
        border: 1px solid #d1d5db;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        transition: all 0.2s;
    }
    .settings-btn-cancel:hover {
        background: #e5e7eb;
        color: #1f2937;
        border-color: #9ca3af;
    }
    .settings-btn-save {
        padding: 12px 30px;
        border-radius: var(--r-sm);
        font-size: 0.9rem;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(37,99,235,0.25);
    }
    
    /* Profile specific responsive styles */
    .profile-hdr-wrapper {
        padding: 0 30px 25px;
        border-bottom: 1px solid var(--bd-lt);
        background: transparent;
        position: relative;
        z-index: 10;
    }
    .profile-hdr-flex {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 20px;
    }
    .profile-avatar-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 2.5rem;
        font-weight: 800;
        border: 4px solid #fff;
        box-shadow: 0 4px 15px rgba(37,99,235,0.25);
        flex-shrink: 0;
        margin-top: -60px;
    }
    .profile-name-block {
        padding-top: 10px;
    }
    
    @media (max-width: 576px) {
        .profile-hdr-wrapper {
            padding: 0 15px 20px;
        }
        .profile-hdr-flex {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }
        .profile-name-block {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .profile-name-block > div {
            justify-content: center !important;
        }
        .hide-mobile {
            display: none !important;
        }
        .responsive-file-input {
            padding: 8px 10px !important;
            font-size: 0.85rem !important;
        }
        .responsive-file-input::file-selector-button {
            padding: 4px 8px;
            margin-right: 8px;
            margin-left: 0;
            font-size: 0.8rem;
        }
        .settings-footer {
            flex-direction: column-reverse;
            padding: 20px 15px;
            gap: 12px;
        }
        .settings-btn-cancel, .settings-btn-save {
            width: 100%;
            text-align: center;
        }
    }
</style>
@push('scripts')
<script>
    document.querySelectorAll('.phone-validate').forEach(function(input) {
        let timer;
        input.addEventListener('input', function() {
            const cleaned = this.value.replace(/[^0-9+\-\s()]/g, '');
            if (this.value !== cleaned) {
                this.value = cleaned;
                const err = this.closest('.col-md-6').querySelector('.phone-error-msg');
                if (err) {
                    err.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> Only digits, +, -, (), and spaces are allowed.';
                    err.style.display = 'block';
                    clearTimeout(timer);
                    timer = setTimeout(function() { err.style.display = 'none'; }, 5000);
                }
            }
        });
    });
    document.querySelectorAll('.toggle-pwd').forEach(function(icon) {
        icon.addEventListener('click', function() {
            const input = this.previousElementSibling;
            if (input && input.type === 'password') {
                input.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else if (input) {
                input.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    });
    document.querySelectorAll('input[type="file"]').forEach(function(input) {
        input.addEventListener('change', function(e) {
            const file = this.files && this.files[0];
            if (!file) return;
            const allowed = ['jpg','jpeg','png','webp'];
            const ext = file.name.split('.').pop().toLowerCase();
            const maxMB = 2;
            if (!allowed.includes(ext)) {
                this.value = '';
                e.stopImmediatePropagation();
                Swal.fire({ icon: 'error', title: 'Invalid Image Format', text: 'Only JPG, JPEG, PNG, and WEBP images are allowed.', confirmButtonColor: '#ef4444' });
                return;
            }
            if (file.size > maxMB * 1024 * 1024) {
                this.value = '';
                e.stopImmediatePropagation();
                Swal.fire({ icon: 'error', title: 'Image Too Large', text: 'Maximum allowed image size is ' + maxMB + ' MB.', confirmButtonColor: '#ef4444' });
            }
        }, true);
    });
</script>
@endpush
@endsection
