@extends('layouts.AdminLTE')
@section('title', 'Member Registration | Rodthbal Kromchomnoum CMS')
@section('sidebar')
    @include('layouts.admin-sidebar')
@endsection
@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h3 class="mb-0">Member Registration</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end mb-0">
                        <li class="breadcrumb-item"><a href="/Admin">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Register Member</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <h3 class="card-title mb-1">New Member Intake</h3>
                                <p class="mb-0 text-body-secondary small">Capture personal, faith, and administrative details for a new member.</p>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="/Admin" class="btn btn-outline-secondary">Back to Dashboard</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('Admin.members.store') }}" method="POST" enctype="multipart/form-data" class="row g-4">
                                @csrf
                                <div class="col-12">
                                    <div class="p-3 p-md-4 border rounded-3 bg-body-tertiary h-100">
                                        <h6 class="text-uppercase text-primary small fw-bold mb-3">Personal Information</h6>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">First Name<span class="text-danger">*</span></label>
                                                <input type="text" name="first_name" class="form-control" placeholder="e.g., John" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Middle Name / Initial</label>
                                                <input type="text" name="middle_name" class="form-control" placeholder="e.g., A.">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Last Name<span class="text-danger">*</span></label>
                                                <input type="text" name="last_name" class="form-control" placeholder="e.g., Doe" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Date of Birth</label>
                                                <input type="date" name="date_of_birth" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Gender</label>
                                                <select name="gender" class="form-select">
                                                    <option value="" selected disabled>Select</option>
                                                    <option value="male">Male</option>
                                                    <option value="female">Female</option>
                                                    <option value="non-binary">Non-binary</option>
                                                    <option value="prefer_not_to_say">Prefer not to say</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Marital Status</label>
                                                <select name="marital_status" class="form-select">
                                                    <option value="" selected disabled>Select</option>
                                                    <option value="single">Single</option>
                                                    <option value="married">Married</option>
                                                    <option value="widowed">Widowed</option>
                                                    <option value="divorced">Divorced</option>
                                                    <option value="separated">Separated</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="p-3 p-md-4 border rounded-3 bg-body-tertiary h-100">
                                        <h6 class="text-uppercase text-primary small fw-bold mb-3">Contact Information</h6>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Phone Number</label>
                                                <input type="tel" name="phone" class="form-control" placeholder="e.g., +855 12 345 678">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Email Address</label>
                                                <input type="email" name="email" class="form-control" placeholder="e.g., name@example.com">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Photo (optional)</label>
                                                <input type="file" name="photo" class="form-control" accept="image/*">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Street Address</label>
                                                <input type="text" name="street" class="form-control" placeholder="House number, street">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">City</label>
                                                <input type="text" name="city" class="form-control">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">State / Province</label>
                                                <input type="text" name="state" class="form-control">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Zip / Postal Code</label>
                                                <input type="text" name="postal_code" class="form-control">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Country</label>
                                                <input type="text" name="country" class="form-control" placeholder="e.g., Cambodia">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="p-3 p-md-4 border rounded-3 bg-body-tertiary h-100">
                                        <h6 class="text-uppercase text-primary small fw-bold mb-3">Family & Relationships</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Spouse's Name</label>
                                                <input type="text" name="spouse_name" class="form-control" placeholder="If married">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Children (names and birthdates)</label>
                                                <textarea name="children_details" rows="2" class="form-control" placeholder="e.g., Anna (2015-04-12), Ben (2018-09-30)"></textarea>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Household Information</label>
                                                <textarea name="household_info" rows="2" class="form-control" placeholder="List other household or grouped family members"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="p-3 p-md-4 border rounded-3 bg-body-tertiary h-100">
                                        <h6 class="text-uppercase text-primary small fw-bold mb-3">Faith Information</h6>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Date of Baptism</label>
                                                <input type="date" name="baptism_date" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Confirmation Date</label>
                                                <input type="date" name="confirmation_date" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="p-3 p-md-4 border rounded-3 bg-body-tertiary h-100">
                                        <h6 class="text-uppercase text-primary small fw-bold mb-3">Church Membership</h6>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Status</label>
                                                <select name="membership_status" class="form-select">
                                                    <option value="active">Active</option>
                                                    <option value="inactive">Inactive</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Member ID / Number</label>
                                                <input type="text" name="member_id" class="form-control" placeholder="Auto-generated or manual">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Date Joined</label>
                                                <input type="date" name="date_joined" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Previous Church Affiliations</label>
                                                <textarea name="previous_church" rows="2" class="form-control" placeholder="Names of previous churches"></textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Denomination</label>
                                                <input type="text" name="denomination" class="form-control" placeholder="If applicable">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Ministry Involvement</label>
                                                <div class="row g-2">
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="choir" name="ministry_involvement[]" id="ministry-choir">
                                                            <label class="form-check-label" for="ministry-choir">Choir</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="hospitality" name="ministry_involvement[]" id="ministry-hospitality">
                                                            <label class="form-check-label" for="ministry-hospitality">Hospitality</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="teaching" name="ministry_involvement[]" id="ministry-teaching">
                                                            <label class="form-check-label" for="ministry-teaching">Teaching</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="youth" name="ministry_involvement[]" id="ministry-youth">
                                                            <label class="form-check-label" for="ministry-youth">Youth</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="prayer" name="ministry_involvement[]" id="ministry-prayer">
                                                            <label class="form-check-label" for="ministry-prayer">Prayer</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-4">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" value="tech" name="ministry_involvement[]" id="ministry-tech">
                                                            <label class="form-check-label" for="ministry-tech">Tech / Media</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12">
                                                        <input type="text" name="ministry_other" class="form-control" placeholder="Other ministries or interests">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="p-3 p-md-4 border rounded-3 bg-body-tertiary h-100">
                                        <h6 class="text-uppercase text-primary small fw-bold mb-3">Additional Details</h6>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Emergency Contact Name</label>
                                                <input type="text" name="emergency_name" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Emergency Contact Relationship</label>
                                                <input type="text" name="emergency_relationship" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Emergency Contact Phone / Email</label>
                                                <input type="text" name="emergency_contact" class="form-control" placeholder="Phone or email">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Preferred Communication Method</label>
                                                <select name="preferred_comm" class="form-select">
                                                    <option value="phone">Phone</option>
                                                    <option value="email">Email</option>
                                                    <option value="text">Text / Messaging</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Occupation / Profession</label>
                                                <input type="text" name="occupation" class="form-control" placeholder="Optional">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Languages Spoken</label>
                                                <input type="text" name="languages" class="form-control" placeholder="Comma-separated">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Hobbies and Talents</label>
                                                <textarea name="hobbies" rows="2" class="form-control" placeholder="Helps match with ministries"></textarea>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Volunteer Preferences</label>
                                                <textarea name="volunteer_preferences" rows="2" class="form-control" placeholder="Where they prefer to serve"></textarea>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Special Needs / Accessibility</label>
                                                <textarea name="special_needs" rows="2" class="form-control" placeholder="Accessibility, dietary, etc."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="p-3 p-md-4 border rounded-3 bg-body-tertiary h-100">
                                        <h6 class="text-uppercase text-primary small fw-bold mb-3">Spiritual Information</h6>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Discipleship / Faith Classes Attended</label>
                                                <input type="text" name="discipleship_classes" class="form-control" placeholder="e.g., Alpha, Foundations">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Prayer Requests</label>
                                                <textarea name="prayer_requests" rows="2" class="form-control"></textarea>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Testimonials / Salvation Story</label>
                                                <textarea name="testimony" rows="2" class="form-control" placeholder="Optional"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="p-3 p-md-4 border rounded-3 bg-body-tertiary h-100">
                                        <h6 class="text-uppercase text-primary small fw-bold mb-3">Administrative Use</h6>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Membership Type</label>
                                                <select name="membership_type" class="form-select">
                                                    <option value="resident">Resident</option>
                                                    <option value="non_resident">Non-resident</option>
                                                    <option value="visitor">Visitor</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Preferred Service Times</label>
                                                <div class="d-flex flex-column gap-1">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="service_times[]" value="sunday_morning" id="service-sunday-morning">
                                                        <label class="form-check-label" for="service-sunday-morning">Sunday Morning</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="service_times[]" value="sunday_evening" id="service-sunday-evening">
                                                        <label class="form-check-label" for="service-sunday-evening">Sunday Evening</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="service_times[]" value="midweek" id="service-midweek">
                                                        <label class="form-check-label" for="service-midweek">Midweek</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Contribution / Donor Information</label>
                                                <textarea name="donor_info" rows="3" class="form-control" placeholder="Optional giving details"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="d-flex justify-content-end gap-2">
                                    <button type="reset" class="btn btn-outline-secondary">Reset</button>
                                    <button type="submit" class="btn btn-primary">Submit Registration</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
