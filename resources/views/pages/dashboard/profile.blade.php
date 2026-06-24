@extends('layouts.dashboard')

@section('content')
    <div>
        <h3 style="margin: 0; font-size: 1.4rem;">Engineer Profile</h3>
        <p style="margin: 10px 0 0; color: rgba(63, 42, 24, 0.72); line-height: 1.7;">
            After signup, engineers can complete their company details and personal details here.
        </p>
    </div>

    @if (session('status'))
        <div style="margin-top: 18px; padding: 14px 16px; border-radius: 16px; background: rgba(88, 142, 63, 0.12); color: #406321; font-weight: 700;">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="margin-top: 18px; padding: 14px 16px; border-radius: 16px; background: rgba(181, 53, 53, 0.1); color: #8f1f1f; font-weight: 700;">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" style="margin-top: 22px; display: grid; gap: 22px;">
        @csrf

        <section style="padding: 20px; border-radius: 22px; border: 1px solid rgba(124, 81, 35, 0.16); background: #fff8eb;">
            <h4 style="margin: 0 0 16px; font-size: 1.08rem;">Basic Details</h4>
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px;">
                <div>
                    <label for="name" style="display: block; margin-bottom: 6px; font-weight: 700;">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="email" style="display: block; margin-bottom: 6px; font-weight: 700;">Email ID</label>
                    <input id="email" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="mobile_number" style="display: block; margin-bottom: 6px; font-weight: 700;">Mobile Number</label>
                    <input id="mobile_number" type="text" name="mobile_number" value="{{ old('mobile_number', auth()->user()->mobile_number) }}" required style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="alternate_mobile_number" style="display: block; margin-bottom: 6px; font-weight: 700;">Alternate Mobile Number</label>
                    <input id="alternate_mobile_number" type="text" name="alternate_mobile_number" value="{{ old('alternate_mobile_number', auth()->user()->alternate_mobile_number) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="designation" style="display: block; margin-bottom: 6px; font-weight: 700;">Designation</label>
                    <input id="designation" type="text" name="designation" value="{{ old('designation', auth()->user()->designation) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="aadhaar_card_number" style="display: block; margin-bottom: 6px; font-weight: 700;">Aadhaar Card Number</label>
                    <input id="aadhaar_card_number" type="text" name="aadhaar_card_number" value="{{ old('aadhaar_card_number', auth()->user()->aadhaar_card_number) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="pan_number" style="display: block; margin-bottom: 6px; font-weight: 700;">PAN Number</label>
                    <input id="pan_number" type="text" name="pan_number" value="{{ old('pan_number', auth()->user()->pan_number) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="gst_number" style="display: block; margin-bottom: 6px; font-weight: 700;">GST Number</label>
                    <input id="gst_number" type="text" name="gst_number" value="{{ old('gst_number', auth()->user()->gst_number) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="experience_years" style="display: block; margin-bottom: 6px; font-weight: 700;">Experience Years</label>
                    <input id="experience_years" type="number" name="experience_years" min="0" max="60" value="{{ old('experience_years', auth()->user()->experience_years) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="date_of_birth" style="display: block; margin-bottom: 6px; font-weight: 700;">Date of Birth</label>
                    <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', optional(auth()->user()->date_of_birth)->format('Y-m-d')) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label for="personal_address" style="display: block; margin-bottom: 6px; font-weight: 700;">Other Details / Personal Address</label>
                    <textarea id="personal_address" name="personal_address" rows="4" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8; resize: vertical;">{{ old('personal_address', auth()->user()->personal_address) }}</textarea>
                </div>
                <div>
                    <label for="aadhaar_attachment" style="display: block; margin-bottom: 6px; font-weight: 700;">Aadhaar Attachment</label>
                    <input id="aadhaar_attachment" type="file" name="aadhaar_attachment" accept=".pdf,.jpg,.jpeg,.png" style="width: 100%; padding: 10px 12px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                    @if (auth()->user()->aadhaar_attachment)
                        <a href="{{ route('profile.document', 'aadhaar') }}" style="display: inline-block; margin-top: 8px; color: #6d4726; font-weight: 700; text-decoration: none;">View current Aadhaar file</a>
                    @endif
                </div>
                <div>
                    <label for="gst_attachment" style="display: block; margin-bottom: 6px; font-weight: 700;">GST Attachment</label>
                    <input id="gst_attachment" type="file" name="gst_attachment" accept=".pdf,.jpg,.jpeg,.png" style="width: 100%; padding: 10px 12px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                    @if (auth()->user()->gst_attachment)
                        <a href="{{ route('profile.document', 'gst') }}" style="display: inline-block; margin-top: 8px; color: #6d4726; font-weight: 700; text-decoration: none;">View current GST file</a>
                    @endif
                </div>
            </div>
        </section>

        <section style="padding: 20px; border-radius: 22px; border: 1px solid rgba(124, 81, 35, 0.16); background: rgba(255, 250, 240, 0.88);">
            <h4 style="margin: 0 0 16px; font-size: 1.08rem;">Company Details</h4>
            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px;">
                <div>
                    <label for="company_name" style="display: block; margin-bottom: 6px; font-weight: 700;">Company Name</label>
                    <input id="company_name" type="text" name="company_name" value="{{ old('company_name', auth()->user()->company_name) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="company_email" style="display: block; margin-bottom: 6px; font-weight: 700;">Company Email</label>
                    <input id="company_email" type="email" name="company_email" value="{{ old('company_email', auth()->user()->company_email) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="company_phone" style="display: block; margin-bottom: 6px; font-weight: 700;">Company Phone</label>
                    <input id="company_phone" type="text" name="company_phone" value="{{ old('company_phone', auth()->user()->company_phone) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="company_pincode" style="display: block; margin-bottom: 6px; font-weight: 700;">Pincode</label>
                    <input id="company_pincode" type="text" name="company_pincode" value="{{ old('company_pincode', auth()->user()->company_pincode) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="company_city" style="display: block; margin-bottom: 6px; font-weight: 700;">City</label>
                    <input id="company_city" type="text" name="company_city" value="{{ old('company_city', auth()->user()->company_city) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div>
                    <label for="company_state" style="display: block; margin-bottom: 6px; font-weight: 700;">State</label>
                    <input id="company_state" type="text" name="company_state" value="{{ old('company_state', auth()->user()->company_state) }}" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8;">
                </div>
                <div style="grid-column: 1 / -1;">
                    <label for="company_address" style="display: block; margin-bottom: 6px; font-weight: 700;">Company Address</label>
                    <textarea id="company_address" name="company_address" rows="4" style="width: 100%; padding: 12px 14px; border: 1px solid rgba(124, 81, 35, 0.16); border-radius: 14px; background: #fffdf8; resize: vertical;">{{ old('company_address', auth()->user()->company_address) }}</textarea>
                </div>
            </div>
        </section>

        <div>
            <button type="submit" style="border: 0; border-radius: 18px; padding: 13px 22px; background: linear-gradient(135deg, #ffd95a, #e8b420); color: #4d2f08; font: inherit; font-weight: 800; cursor: pointer; box-shadow: 0 16px 28px rgba(232, 180, 32, 0.28);">
                Save Profile
            </button>
        </div>
    </form>
@endsection
