<x-layouts.public title="Book an Appointment">
    <div class="max-w-6xl mx-auto grid lg:grid-cols-2 gap-12 items-start">

        {{-- Left: info column --}}
        <div>
            <h1 class="text-3xl font-heading font-bold text-clinic-heading mb-3">Quick &amp; Easy Online Booking</h1>
            <p class="text-clinic-text mb-8">
                Book your appointment in just a few simple steps. Our healthcare professionals are ready to provide you
                with the best medical care tailored to your needs.
            </p>

            <div class="space-y-6 mb-8">
                <div class="flex gap-4">
                    <div
                        class="w-11 h-11 shrink-0 rounded-full bg-clinic-accent/10 text-clinic-accent flex items-center justify-center text-lg">
                        📅</div>
                    <div>
                        <h3 class="font-heading font-semibold text-clinic-heading">Flexible Scheduling</h3>
                        <p class="text-sm text-clinic-text mt-0.5">Choose from available time slots that fit your busy
                            schedule.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div
                        class="w-11 h-11 shrink-0 rounded-full bg-clinic-accent/10 text-clinic-accent flex items-center justify-center text-lg">
                        ⏱️</div>
                    <div>
                        <h3 class="font-heading font-semibold text-clinic-heading">Quick Response</h3>
                        <p class="text-sm text-clinic-text mt-0.5">Our staff will review and confirm your appointment
                            request.</p>
                    </div>
                </div>
                <div class="flex gap-4">
                    <div
                        class="w-11 h-11 shrink-0 rounded-full bg-clinic-accent/10 text-clinic-accent flex items-center justify-center text-lg">
                        🛡️</div>
                    <div>
                        <h3 class="font-heading font-semibold text-clinic-heading">Expert Medical Care</h3>
                        <p class="text-sm text-clinic-text mt-0.5">Qualified doctors and specialists at your service.
                        </p>
                    </div>
                </div>
            </div>

            <div class="bg-clinic-accent/5 border border-clinic-accent/20 rounded-xl p-5">
                <p class="font-heading font-semibold text-clinic-heading flex items-center gap-2">📞 Emergency Hotline
                </p>
                <p class="text-sm text-clinic-text mt-1">
                    Call <span class="text-clinic-accent font-semibold">+1 (555) 911-4567</span> for urgent medical
                    assistance.
                </p>
            </div>
        </div>

        {{-- Right: form column --}}
        <div class="clinic-card p-8">
            @if ($errors->any())
                <div class="mb-4 p-4 rounded-lg border-l-4 border-red-500 text-red-700 bg-red-50">
                    <ul class="text-sm list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('booking.store') }}" method="POST" class="space-y-6" novalidate>
                @csrf

                {{-- Patient Information --}}
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-clinic-muted mb-3">Patient Information</h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-clinic-heading mb-1">
                                Full Name <span class="text-clinic-danger" aria-hidden="true">*</span>
                            </label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                autocomplete="name"
                                class="w-full rounded-lg border-clinic-border focus:border-clinic-accent focus:ring-clinic-accent">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-clinic-heading mb-1">
                                Phone Number <span class="text-clinic-danger" aria-hidden="true">*</span>
                            </label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required
                                autocomplete="tel"
                                class="w-full rounded-lg border-clinic-border focus:border-clinic-accent focus:ring-clinic-accent">
                        </div>
                        <div>
                            <label for="age" class="block text-sm font-medium text-clinic-heading mb-1">Age</label>
                            <input id="age" type="number" name="age" value="{{ old('age') }}" min="0" max="150"
                                class="w-full rounded-lg border-clinic-border focus:border-clinic-accent focus:ring-clinic-accent">
                        </div>
                        <div>
                            <label for="gender" class="block text-sm font-medium text-clinic-heading mb-1">Gender</label>
                            <select id="gender" name="gender"
                                class="w-full rounded-lg border-clinic-border focus:border-clinic-accent focus:ring-clinic-accent">
                                <option value="">Select Gender</option>
                                <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Appointment Information --}}
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-clinic-muted mb-3">Appointment Information</h2>
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="department_id" class="block text-sm font-medium text-clinic-heading mb-1">
                                Department <span class="text-clinic-danger" aria-hidden="true">*</span>
                            </label>
                            <select id="department_id" name="department_id" required
                                class="w-full rounded-lg border-clinic-border focus:border-clinic-accent focus:ring-clinic-accent">
                                <option value="">Select Department</option>
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}"
                                        {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="doctor_id" class="block text-sm font-medium text-clinic-heading mb-1">
                                Doctor <span class="text-clinic-danger" aria-hidden="true">*</span>
                            </label>
                            <select id="doctor_id" name="doctor_id" required
                                class="w-full rounded-lg border-clinic-border focus:border-clinic-accent focus:ring-clinic-accent">
                                <option value="">Select Doctor</option>
                                @foreach ($doctors as $doctor)
                                    <option value="{{ $doctor->id }}"
                                        {{ old('doctor_id') == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="appointment_date" class="block text-sm font-medium text-clinic-heading mb-1">
                                Date <span class="text-clinic-danger" aria-hidden="true">*</span>
                            </label>
                            <input id="appointment_date" type="date" name="appointment_date"
                                value="{{ old('appointment_date') }}" min="{{ now()->toDateString() }}" required
                                class="w-full rounded-lg border-clinic-border focus:border-clinic-accent focus:ring-clinic-accent">
                        </div>
                        <div>
                            <label for="appointment_time" class="block text-sm font-medium text-clinic-heading mb-1">
                                Time <span class="text-clinic-danger" aria-hidden="true">*</span>
                            </label>
                            <input id="appointment_time" type="time" name="appointment_time"
                                value="{{ old('appointment_time') }}" required
                                class="w-full rounded-lg border-clinic-border focus:border-clinic-accent focus:ring-clinic-accent">
                        </div>
                    </div>
                </div>

                {{-- Additional Note --}}
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-clinic-muted mb-3">Additional Note</h2>
                    <label for="note" class="sr-only">Reason for visit</label>
                    <textarea id="note" name="note" rows="3"
                        placeholder="Please describe your symptoms or reason for visit (optional)"
                        class="w-full rounded-lg border-clinic-border focus:border-clinic-accent focus:ring-clinic-accent">{{ old('note') }}</textarea>
                </div>

                <button type="submit"
                    class="w-full bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold py-3 rounded-lg">
                    Book Appointment
                </button>
                <p class="text-xs text-clinic-muted text-center">
                    <span class="text-clinic-danger" aria-hidden="true">*</span> Required field
                </p>
            </form>
        </div>
    </div>

    {{-- 4-step process --}}
    <div class="max-w-6xl mx-auto grid sm:grid-cols-4 gap-8 mt-16 text-center">
        <div>
            <div
                class="w-10 h-10 mx-auto rounded-full bg-clinic-accent text-white flex items-center justify-center font-bold mb-3">
                1</div>
            <p class="text-3xl mb-2">👤</p>
            <h4 class="font-heading font-semibold text-clinic-heading">Fill Details</h4>
            <p class="text-sm text-clinic-text mt-1">Provide your personal information and select your preferred
                department.</p>
        </div>
        <div>
            <div
                class="w-10 h-10 mx-auto rounded-full bg-clinic-accent text-white flex items-center justify-center font-bold mb-3">
                2</div>
            <p class="text-3xl mb-2">📅</p>
            <h4 class="font-heading font-semibold text-clinic-heading">Choose Date</h4>
            <p class="text-sm text-clinic-text mt-1">Select your preferred date and time slot from available options.
            </p>
        </div>
        <div>
            <div
                class="w-10 h-10 mx-auto rounded-full bg-clinic-accent text-white flex items-center justify-center font-bold mb-3">
                3</div>
            <p class="text-3xl mb-2">✅</p>
            <h4 class="font-heading font-semibold text-clinic-heading">Confirmation</h4>
            <p class="text-sm text-clinic-text mt-1">Receive confirmation and appointment details on the next page.</p>
        </div>
        <div>
            <div
                class="w-10 h-10 mx-auto rounded-full bg-clinic-accent text-white flex items-center justify-center font-bold mb-3">
                4</div>
            <p class="text-3xl mb-2">💙</p>
            <h4 class="font-heading font-semibold text-clinic-heading">Get Treatment</h4>
            <p class="text-sm text-clinic-text mt-1">Visit our clinic at your scheduled time and receive quality care.
            </p>
        </div>
    </div>
</x-layouts.public>
