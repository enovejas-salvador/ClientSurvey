<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CHEDRO5: Client Survey</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="{{ asset('images/ched-logo.png') }}" type="image/png">
</head>
<body class="bg-gray-100 font-sans">
<div class="min-h-screen flex items-center justify-center">
    <div class="w-full max-w-2xl bg-white p-8 rounded-lg shadow-lg">
        <div class="relative border-b bg-gradient-to-b from-blue-100 to-gray-100">  
            <div class="relative flex justify-center mt-2">
                <div class="bg-gray-900 text-white text-center py-1 px-8 font-semibold text-sm rounded shadow-md w-40">
                    CHEDRO 5
                </div>
            </div>

            <!-- Background Section with CHED Logo Behind Text -->
            <div class="relative h-48 flex items-center justify-center text-center overflow-hidden">
                <!-- Background Image -->
                <img 
                    src="{{ asset('images/mountain.png') }}" 
                    alt="Background" 
                    class="absolute bottom-0 left-0 w-full object-cover opacity-20 grayscale"
                    style="height: 60%;"
                >

                <!-- CHED Logo Behind Text -->
                <img 
                    src="{{ asset('images/ched-logo.png') }}" 
                    alt="CHED Logo" 
                    class="absolute w-20 h-20 object-contain grayscale opacity-40"
                >

                <!-- Overlay -->
                <div class="absolute inset-0 bg-white opacity-20"></div>

                <!-- Foreground Text -->
                <h1 class="relative z-10 text-3xl font-bold text-gray-800 drop-shadow-md">
                    Client Satisfaction Measurement
                </h1>
            </div>
        </div>

        <!-- Title Section -->
        <div class="p-6 border-b">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">CHEDRO5: Client Satisfaction Measurement</h1>
            <p class="text-gray-700 leading-relaxed text-justify">
                <strong>HELP US SERVE YOU BETTER!</strong><br><br>
                The Client Satisfaction Measurement (CSM) tracks the customer experience of government offices.
                Your feedback on your recently concluded transaction will help this office provide a better service.
                Personal information shared will be kept confidential and you always have the option to not answer this form.
            </p>
        </div>

        <form action="{{ url('/submit-client') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium mb-1">Purpose <span class="text-red-500">*</span></label>
                <select name="choice" required
                    class="w-full border border-gray-300 rounded-md px-3 py-2
                           hover:border-blue-500 hover:bg-blue-50
                           focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                    <option value="" disabled selected hidden>Select</option>
                    <option value="Inquiries">Inquiries</option>
                    <option value="Services">Services</option>
                </select>
            </div>

            <div id="services-section" class="hidden">
                <label class="block font-medium mb-1">Specific Service <span class="text-red-500">*</span></label>
                <select name="specific_service" 
                    class="w-full border border-gray-300 rounded-md px-3 py-2 overflow-auto max-h-48
                           hover:border-blue-500 hover:bg-blue-50
                           focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                    <option value="" disabled selected hidden>Select Service</option>
                    <option value="document_cav" title="Application for Certification, Authentication and Verification (C.A.V.) of Academic Records">
                        Application for Certification, Authentication and Verification (C.A.V.) of Academic Records
                    </option>
                    <option value="document_cert_student_records" title="Application for Certification of Student Records and Other Relevant Documents">
                        Application for Certification of Student Records and Other Relevant Documents
                    </option>
                    <option value="complaint_initial_permit" title="Application for Initial Permit (IP)/Government Recognition (GR)/Certificate of Program Compliance (COPC) for Undergraduate Programs, Except Medicine, Dentistry, Nursing, Engineering, BSMT, BSMarE, Programs Without Existing Policies, Standards and Guidelines (PSGs) and LEB">
                        Application for Initial Permit/GR/COPC for Undergraduate Programs
                    </option>
                    <option value="consultation_special_orders" title="Application for Issuance of Special Orders (SOs)">
                        Application for Issuance of Special Orders (SOs)
                    </option>
                    <option value="consultation_nstp_serial" title="Application for National Service Training Program (NSTP) Serial Numbers">
                        Application for National Service Training Program (NSTP) Serial Numbers
                    </option>
                    <option value="consultation_renewal_permit" title="Application for Renewal Permit to Operate Undergraduate Programs, except Medicine, Dentistry, Nursing, Engineering, BSMT, BSMarE, Programs Without Existing Policies, Standards and Guidelines (PSGs) and LEB">
                        Application for Renewal Permit to Operate Undergraduate Programs
                    </option>
                    <option value="consultation_stufaps" title="Application for Student Financial Assistance Programs (StuFAPS)">
                        Application for Student Financial Assistance Programs (StuFAPS)
                    </option>
                    <option value="consultation_filing_complaints" title="Filing of Complaints, Appeals or Motions for Reconsideration">
                        Filing of Complaints, Appeals or Motions for Reconsideration
                    </option>
                    <option value="consultation_endorsement_sec" title="Request for Endorsement of Articles of Incorporation and By-Laws of New PHEIs to SEC">
                        Request for Endorsement of Articles of Incorporation and By-Laws of New PHEIs to SEC
                    </option>
                    <option value="consultation_payment_stufaps" title="Request for Payment of Financial Benefits for STUFAPs Grantees">
                        Request for Payment of Financial Benefits for STUFAPs Grantees
                    </option>
                    <option value="consultation_graduate_programs" title="Application for Permit/Recognition/COPC to operate Graduate Programs, Dentistry, Nursing, Engineering, Programs without existing Policies, Standards and Guidelines (PSGs)">
                        Application for Permit/Recognition/COPC to operate Graduate Programs
                    </option>
                    <option value="consultation_increase_tuition" title="Application for Increase in Tuition and Other School Fees (TOSF)">
                        Application for Increase in Tuition and Other School Fees (TOSF)
                    </option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" required 
                        class="w-full border border-gray-300 rounded-md px-3 py-2
                               hover:border-blue-500 hover:bg-blue-50
                               focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                </div>

                <div>
                    <label class="block font-medium mb-1">Contact Number <span class="text-red-500">*</span></label>
                    <div class="flex items-center">
                        <span class="bg-gray-100 border border-gray-300 rounded-l px-3 py-2 text-gray-700">
                            +63
                        </span>
                        <input type="tel" name="contact_number" required 
                            class="border border-gray-300 rounded-r px-3 py-2 w-full
                                   hover:border-blue-500 hover:bg-blue-50
                                   focus:outline-none focus:ring-2 focus:ring-blue-400 transition"
                            placeholder="9123456789" pattern="^9\d{9}$" maxlength="10">
                    </div>
                    <small class="text-gray-500 text-sm">Enter your number (e.g., 9123456789)</small>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium mb-1">Sex <span class="text-red-500">*</span></label>
                    <select name="sex" required 
                        class="w-full border border-gray-300 rounded-md px-3 py-2
                               hover:border-blue-500 hover:bg-blue-50
                               focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                        <option value="" disabled selected hidden>Select</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>

                <div>
                    <label class="block font-medium mb-1">Age <span class="text-red-500">*</span></label>
                    <input type="number" name="age" required min="1" max="120" 
                        class="w-full border border-gray-300 rounded-md px-3 py-2
                               hover:border-blue-500 hover:bg-blue-50
                               focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                </div>
            </div>

            <div>
                <label class="block font-medium mb-1">Region <span class="text-red-500">*</span></label>
                <select name="region" required 
                    class="w-full border border-gray-300 rounded-md px-3 py-2
                           hover:border-blue-500 hover:bg-blue-50
                           focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                    <option value="" disabled selected hidden>Select</option>
                    <option value="Region I – Ilocos Region">Region I – Ilocos Region</option>
                    <option value="Region II – Cagayan Valley">Region II – Cagayan Valley</option>
                    <option value="Region III – Central Luzon">Region III – Central Luzon</option>
                    <option value="Region IV-A – CALABARZON">Region IV-A – CALABARZON</option>
                    <option value="Region IV-B – MIMAROPA">Region IV-B – MIMAROPA</option>
                    <option value="Region V – Bicol Region" selected>Region V – Bicol Region</option>
                    <option value="Region VI – Western Visayas">Region VI – Western Visayas</option>
                    <option value="Region VII – Central Visayas">Region VII – Central Visayas</option>
                    <option value="Region VIII – Eastern Visayas">Region VIII – Eastern Visayas</option>
                    <option value="Region IX – Zamboanga Peninsula">Region IX – Zamboanga Peninsula</option>
                    <option value="Region X – Northern Mindanao">Region X – Northern Mindanao</option>
                    <option value="Region XI – Davao Region">Region XI – Davao Region</option>
                    <option value="Region XII – SOCCSKSARGEN">Region XII – SOCCSKSARGEN</option>
                    <option value="CAR – Cordillera Administrative Region">CAR – Cordillera Administrative Region</option>
                    <option value="NCR – National Capital Region">NCR – National Capital Region</option>
                    <option value="CARAGA – Caraga Region">CARAGA – Caraga Region</option>
                    <option value="BARMM – Bangsamoro Autonomous Region in Muslim Mindanao">BARMM – Bangsamoro Autonomous Region in Muslim Mindanao</option>
                </select>
            </div>

            <div>
                <label class="block font-medium mb-1">Client Type <span class="text-red-500">*</span></label>
                <select name="client_type" required 
                    class="w-full border border-gray-300 rounded-md px-3 py-2
                           hover:border-blue-500 hover:bg-blue-50
                           focus:outline-none focus:ring-2 focus:ring-blue-400 transition">
                    <option value="" disabled selected hidden>Select</option>
                    <option value="Citizen">Citizen</option>
                    <option value="Business">Business</option>
                    <option value="Government">Government</option>
                </select>
            </div>

            <div class="text-center pt-4">
                <button type="submit" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg 
                        shadow-md hover:shadow-lg transition transform hover:scale-105">
                    Proceed
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelector("form").addEventListener("submit", function(e) {
        const button = this.querySelector("button[type='submit']");
        button.innerText = "Redirecting to Survey...";
        button.disabled = true;
        button.classList.add("opacity-70", "cursor-not-allowed");
    });

    const choiceSelect = document.querySelector('select[name="choice"]');
    const serviceSection = document.getElementById('services-section');

    choiceSelect.addEventListener('change', function() {
        if (this.value === 'Services') {
            serviceSection.classList.remove('hidden');
        } else {
            serviceSection.classList.add('hidden');
        }
    });
</script>
</body>
</html>
