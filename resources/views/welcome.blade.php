<x-layouts.public title="Quality Care, Simplified">

    {{-- Hero --}}
    <section id="home" class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center py-6">
        <div>
            <span class="inline-block bg-clinic-accent/10 text-clinic-accent text-xs font-semibold px-3 py-1 rounded-full mb-4">
                TRUSTED HEALTHCARE PROVIDER
            </span>
            <h1 class="text-4xl md:text-5xl font-heading font-extrabold text-clinic-heading leading-tight mb-4">
                Excellence in Medical Care, Every Visit
            </h1>
            <p class="text-clinic-text mb-8">
                Book an appointment in minutes and let our staff take care of the rest — from check-in to treatment, all
                in one place.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('booking.create') }}"
                    class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-6 py-3 rounded-lg">
                    Book Appointment
                </a>
                <a href="#about"
                    class="border border-clinic-border text-clinic-text hover:bg-clinic-surface font-semibold px-6 py-3 rounded-lg">
                    Learn More
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="clinic-card p-6">
                <p class="text-3xl font-heading font-bold text-clinic-accent">{{ $stats['doctors'] }}+</p>
                <p class="text-sm text-clinic-text mt-1">Medical Specialists</p>
            </div>
            <div class="clinic-card p-6">
                <p class="text-3xl font-heading font-bold text-clinic-accent">{{ $stats['departments'] }}+</p>
                <p class="text-sm text-clinic-text mt-1">Departments</p>
            </div>
            <div class="clinic-card p-6">
                <p class="text-3xl font-heading font-bold text-clinic-accent">{{ $stats['patients'] }}+</p>
                <p class="text-sm text-clinic-text mt-1">Patients Served</p>
            </div>
            <div class="clinic-card p-6">
                <p class="text-3xl font-heading font-bold text-clinic-accent">24/7</p>
                <p class="text-sm text-clinic-text mt-1">Emergency Support</p>
            </div>
        </div>
    </section>

    {{-- About --}}
    <section id="about" class="max-w-6xl mx-auto py-16 grid md:grid-cols-2 gap-12 items-center scroll-mt-20">
        <div class="clinic-card p-8 order-2 md:order-1">
            <div class="grid grid-cols-2 gap-4">
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 shrink-0 rounded-lg bg-clinic-accent/10 text-clinic-accent flex items-center justify-center">
                        <x-icon name="check" class="w-5 h-5" />
                    </span>
                    <p class="text-sm text-clinic-text">Qualified, experienced doctors across every department</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 shrink-0 rounded-lg bg-clinic-accent/10 text-clinic-accent flex items-center justify-center">
                        <x-icon name="check" class="w-5 h-5" />
                    </span>
                    <p class="text-sm text-clinic-text">Modern, comfortable rooms and facilities</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 shrink-0 rounded-lg bg-clinic-accent/10 text-clinic-accent flex items-center justify-center">
                        <x-icon name="check" class="w-5 h-5" />
                    </span>
                    <p class="text-sm text-clinic-text">On-site pharmacy with real-time stock tracking</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-9 h-9 shrink-0 rounded-lg bg-clinic-accent/10 text-clinic-accent flex items-center justify-center">
                        <x-icon name="check" class="w-5 h-5" />
                    </span>
                    <p class="text-sm text-clinic-text">Transparent, itemized invoicing for every visit</p>
                </div>
            </div>
        </div>
        <div class="order-1 md:order-2">
            <span class="inline-block bg-clinic-accent/10 text-clinic-accent text-xs font-semibold px-3 py-1 rounded-full mb-4">
                ABOUT GREATDOC CLINIC
            </span>
            <h2 class="text-2xl md:text-3xl font-heading font-bold text-clinic-heading mb-4">
                Care that puts patients first
            </h2>
            <p class="text-clinic-text mb-4">
                GreatDoc Clinic brings together experienced doctors, modern facilities, and a streamlined booking and
                billing system so patients spend less time waiting and more time being cared for.
            </p>
            <p class="text-clinic-text">
                From your first appointment request to treatment and invoicing, every step is tracked in one secure
                system — giving our staff the full picture and giving you peace of mind.
            </p>
        </div>
    </section>

    {{-- Services --}}
    <section id="services" class="max-w-6xl mx-auto py-16 scroll-mt-20">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading text-center mb-2">Our Services</h2>
        <p class="text-clinic-text text-center mb-10">Comprehensive care across every department</p>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="clinic-card p-6">
                <div class="w-10 h-10 rounded-lg bg-clinic-accent/10 text-clinic-accent flex items-center justify-center mb-3">
                    🩺</div>
                <h3 class="font-heading font-semibold text-clinic-heading mb-1">General Consultation</h3>
                <p class="text-sm text-clinic-text">Checkups, diagnosis, and treatment from experienced physicians.</p>
            </div>
            <div class="clinic-card p-6">
                <div class="w-10 h-10 rounded-lg bg-clinic-accent/10 text-clinic-accent flex items-center justify-center mb-3">
                    💊</div>
                <h3 class="font-heading font-semibold text-clinic-heading mb-1">Pharmacy</h3>
                <p class="text-sm text-clinic-text">On-site medicine dispensing with every visit.</p>
            </div>
            <div class="clinic-card p-6">
                <div class="w-10 h-10 rounded-lg bg-clinic-accent/10 text-clinic-accent flex items-center justify-center mb-3">
                    🛏️</div>
                <h3 class="font-heading font-semibold text-clinic-heading mb-1">Inpatient Rooms</h3>
                <p class="text-sm text-clinic-text">Comfortable rooms for patients who need to stay for observation or
                    recovery.</p>
            </div>
        </div>

        {{-- Departments (from PostgreSQL) --}}
        @if ($departments->isNotEmpty())
            <h3 class="text-lg font-heading font-semibold text-clinic-heading text-center mt-14 mb-6">Our Departments</h3>
            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach ($departments as $department)
                    <div class="clinic-card p-5 flex items-start justify-between gap-3">
                        <div>
                            <p class="font-heading font-semibold text-clinic-heading">{{ $department->name }}</p>
                            @if ($department->description)
                                <p class="text-sm text-clinic-text mt-1">{{ Str::limit($department->description, 80) }}</p>
                            @endif
                        </div>
                        <span class="shrink-0 text-xs font-semibold px-2.5 py-1 rounded-full bg-clinic-accent/10 text-clinic-accent">
                            {{ $department->doctors_count }} {{ Str::plural('doctor', $department->doctors_count) }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Doctors (from PostgreSQL, public-safe fields only) --}}
    <section id="doctors" class="max-w-6xl mx-auto py-16 scroll-mt-20">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading text-center mb-2">Meet Our Doctors</h2>
        <p class="text-clinic-text text-center mb-10">Experienced specialists dedicated to your care</p>

        @if ($doctors->isNotEmpty())
            <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($doctors as $doctor)
                    <div class="clinic-card p-6 text-center">
                        <div class="w-16 h-16 mx-auto rounded-full bg-clinic-accent/10 text-clinic-accent flex items-center justify-center text-xl font-heading font-bold mb-3">
                            {{ Str::of($doctor->name)->explode(' ')->map(fn ($p) => Str::substr($p, 0, 1))->take(2)->implode('') }}
                        </div>
                        <p class="font-heading font-semibold text-clinic-heading">Dr. {{ $doctor->name }}</p>
                        <p class="text-sm text-clinic-accent mt-0.5">{{ $doctor->department->name ?? '—' }}</p>
                        @if ($doctor->skill)
                            <p class="text-xs text-clinic-text mt-1">{{ $doctor->skill }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-sm text-clinic-text">Doctor profiles will appear here once added.</p>
        @endif
    </section>

    {{-- Contact --}}
    <section id="contact" class="max-w-6xl mx-auto py-16 scroll-mt-20">
        <div class="clinic-card p-8 md:p-10 grid md:grid-cols-3 gap-8">
            <div>
                <h2 class="text-2xl font-heading font-bold text-clinic-heading mb-2">Get in Touch</h2>
                <p class="text-sm text-clinic-text">
                    Have a question or need to reach us? We're here to help, or you can book an appointment directly
                    online.
                </p>
                <a href="{{ route('booking.create') }}"
                    class="inline-block mt-6 bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-6 py-3 rounded-lg">
                    Book Appointment
                </a>
            </div>
            <div class="flex items-start gap-3">
                <span class="w-10 h-10 shrink-0 rounded-lg bg-clinic-accent/10 text-clinic-accent flex items-center justify-center">📍</span>
                <div>
                    <p class="font-heading font-semibold text-clinic-heading text-sm">Address</p>
                    <p class="text-sm text-clinic-text mt-1">123 Wellness Avenue, Phnom Penh, Cambodia</p>
                </div>
            </div>
            <div class="space-y-6">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 shrink-0 rounded-lg bg-clinic-accent/10 text-clinic-accent flex items-center justify-center">📞</span>
                    <div>
                        <p class="font-heading font-semibold text-clinic-heading text-sm">Phone</p>
                        <p class="text-sm text-clinic-text mt-1">+855 (0)23 456 789</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 shrink-0 rounded-lg bg-clinic-accent/10 text-clinic-accent flex items-center justify-center">✉️</span>
                    <div>
                        <p class="font-heading font-semibold text-clinic-heading text-sm">Email</p>
                        <p class="text-sm text-clinic-text mt-1">contact@greatdocclinic.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layouts.public>
