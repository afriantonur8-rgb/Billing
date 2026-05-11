    const hargaPaket = {
        'Pro': 4999,
        'Elite': 7999
    };

    const diskonPeriode = {
        1: 0,
        3: 5,
        6: 10,
        12: 20
    };

    // DOM Elements
    const formSteps = document.querySelectorAll('.form-step');
    const steps = document.querySelectorAll('.step');
    const lines = document.querySelectorAll('.step-line');
    const packageCards = document.querySelectorAll('.package-card');
    const periodOptions = document.querySelectorAll('.period-option');

    // State
    let currentPeriod = 1;
    let selectedPackage = null;
    let packagePrice = 0;
    let periodDiscountRate = 0;

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        // Set tanggal mulai ke hari ini
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('input_tanggal_mulai').value = today;

        // Event listeners
        initializeEventListeners();
        calculateTotal(); // Initial calculation
    });

    function initializeEventListeners() {
        // Karyawan selection
        document.getElementById('select_karyawan').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const perusahaan = selected.getAttribute('data-perusahaan') || '';
            document.getElementById('nama_perusahaan').value = perusahaan;
            document.getElementById('id_karyawan').value = this.value;
        });

        // Period selection
        periodOptions.forEach(option => {
            option.addEventListener('click', function() {
                periodOptions.forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');

                const period = this.getAttribute('data-period');
                const customInput = document.getElementById('customPeriodInput');

                if (period === 'custom') {
                    customInput.style.display = 'block';
                    currentPeriod = parseInt(document.getElementById('periode_custom').value) || 1;
                    periodDiscountRate = 0;
                } else {
                    customInput.style.display = 'none';
                    currentPeriod = parseInt(period);
                    periodDiscountRate = diskonPeriode[currentPeriod] || 0;
                }
                document.getElementById('periode_langganan').value = currentPeriod;
                calculateEndDate();
                calculateTotal();
            });
        });

        // Custom period input
        document.getElementById('periode_custom').addEventListener('input', function() {
            currentPeriod = parseInt(this.value) || 1;
            periodDiscountRate = 0; // No discount for custom period
            document.getElementById('periode_langganan').value = currentPeriod;
            calculateEndDate();
            calculateTotal();
        });

        // Package selection
        packageCards.forEach(card => {
            card.addEventListener('click', function() {
                packageCards.forEach(c => c.classList.remove('selected'));
                this.classList.add('selected');

                const radio = this.querySelector('input[type="radio"]');
                radio.checked = true;

                selectedPackage = this.getAttribute('data-paket');
                packagePrice = parseInt(this.getAttribute('data-harga'));

                document.getElementById('customPackageInput').style.display = 'none';
                document.getElementById('tipe_paket').value = selectedPackage;

                calculateTotal();
            });
        });

        // Custom price input
        document.getElementById('harga_custom').addEventListener('input', function() {
            packagePrice = parseInt(this.value) || 0;
            calculateTotal();
        });

        // Custom package name
        document.getElementById('nama_paket_custom').addEventListener('input', function() {
            selectedPackage = this.value || 'Custom';
            document.getElementById('tipe_paket').value = selectedPackage;
            calculateTotal();
        });

        // Date and calculation inputs
        document.getElementById('input_tanggal_mulai').addEventListener('change', calculateEndDate);
        document.getElementById('input_pajak').addEventListener('input', calculateTotal);
        document.getElementById('input_discount').addEventListener('input', calculateTotal);
    }

    // Step Navigation
    function nextStep(step) {
        if (step === 2 && !validateStep1()) return;
        if (step === 3 && !validateStep2()) return;

        formSteps.forEach(s => s.classList.remove('active'));
        document.getElementById(`step${step}`).classList.add('active');
        updateStepIndicator(step);

        if (step === 3) { // Recalculate when moving to summary
            calculateTotal();
        }
    }

    function prevStep(step) {
        formSteps.forEach(s => s.classList.remove('active'));
        document.getElementById(`step${step}`).classList.add('active');
        updateStepIndicator(step);
    }

    function updateStepIndicator(currentStep) {
        steps.forEach((step, index) => {
            step.classList.toggle('active', index + 1 <= currentStep);
        });
        lines.forEach((line, index) => {
            line.classList.toggle('active', index + 1 < currentStep);
        });
    }

    // Validation
    function validateStep1() {
        const karyawan = document.getElementById('select_karyawan').value;
        if (!karyawan) {
            alert('Silakan pilih karyawan terlebih dahulu');
            return false;
        }
        return true;
    }

    function validateStep2() {
        const packageSelected = document.querySelector('input[name="paket_radio"]:checked');
        if (!packageSelected) {
            alert('Silakan pilih paket terlebih dahulu');
            return false;
        }
        const tanggalMulai = document.getElementById('input_tanggal_mulai').value;
        if (!tanggalMulai) {
            alert('Silakan pilih tanggal mulai');
            return false;
        }
        return true;
    }

    // Calculations
    function calculateEndDate() {
        const startDateInput = document.getElementById('input_tanggal_mulai').value;
        if (!startDateInput) return;

        const startDate = new Date(startDateInput);
        if (!isNaN(startDate.getTime())) {
            const endDate = new Date(startDate);
            endDate.setMonth(endDate.getMonth() + currentPeriod);

            const endDateString = endDate.toISOString().split('T')[0];
            document.getElementById('input_tanggal_berakhir').value = endDateString;
            document.getElementById('tanggal_mulai').value = startDateInput;
            document.getElementById('tanggal_berakhir').value = endDateString;
        }
    }

    function calculateTotal() {
        const basePrice = packagePrice * currentPeriod;
        const taxRate = parseFloat(document.getElementById('input_pajak').value) || 0;
        const discountRate = parseFloat(document.getElementById('input_discount').value) || 0;
        const periodDiscountAmount = (basePrice * periodDiscountRate) / 100;
        const subtotalAfterPeriodDiscount = basePrice - periodDiscountAmount;
        const additionalDiscountAmount = (subtotalAfterPeriodDiscount * discountRate) / 100;
        const taxAmount = (subtotalAfterPeriodDiscount * taxRate) / 100;
        const total = subtotalAfterPeriodDiscount + taxAmount - additionalDiscountAmount;

        document.getElementById('summaryPackage').textContent = selectedPackage || '-';
        document.getElementById('summaryPeriod').textContent = currentPeriod + ' Bulan';
        document.getElementById('summaryBasePrice').textContent = formatCurrency(basePrice);
        document.getElementById('summaryPeriodDiscount').textContent = periodDiscountRate > 0 ?
            `- ${formatCurrency(periodDiscountAmount)} (${periodDiscountRate}%)` : '- Rp 0';
        document.getElementById('summarySubtotal').textContent = formatCurrency(subtotalAfterPeriodDiscount);
        document.getElementById('taxRate').textContent = taxRate;
        document.getElementById('summaryTax').textContent = formatCurrency(taxAmount);
        document.getElementById('discountRate').textContent = discountRate;
        document.getElementById('summaryDiscount').textContent = discountRate > 0 ?
            `- ${formatCurrency(additionalDiscountAmount)}` : '- Rp 0';
        document.getElementById('summaryTotal').textContent = formatCurrency(total);

        document.getElementById('total_harga').value = total;
        document.getElementById('pajak_hidden').value = taxRate;
        document.getElementById('discount_hidden').value = discountRate;
        document.getElementById('harga_per_bulan').value = packagePrice;
    }

    // Utility functions
    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(amount);
    }

    // =======================================================
    // ## FUNGSI SUBMIT YANG DIPERBAIKI ##
    // =======================================================
    document.getElementById('invoiceForm').addEventListener('submit', function(e) {
        // Hentikan pengiriman form untuk sementara
        e.preventDefault();

        // 1. Lakukan validasi terlebih dahulu
        if (!validateStep1() || !validateStep2()) {
            alert('Pastikan semua data di langkah sebelumnya sudah terisi dengan benar.');
            return; // Hentikan proses jika validasi gagal
        }

        // 2. Lakukan kalkulasi akhir untuk memastikan semua nilai numerik sudah benar
        calculateEndDate();
        calculateTotal();

        // 3. Ambil nilai FINAL langsung dari elemen form yang sudah terisi
        const finalPackageName = document.getElementById('tipe_paket').value;
        const finalPeriod = document.getElementById('periode_langganan').value;

        // 4. Buat deskripsi yang benar menggunakan backticks (`)
        const deskripsiFinal = `Langganan Paket ${finalPackageName} selama ${finalPeriod} bulan.`;

        // 5. Setel nilai input deskripsi dengan string yang sudah benar
        document.getElementById('deskripsi_paket').value = deskripsiFinal;

        // 6. Lanjutkan dengan konfirmasi
        const totalAmount = document.getElementById('summaryTotal').textContent;
        if (confirm(`Apakah Anda yakin ingin membuat invoice dengan total ${totalAmount}?`)) {
            // Jika pengguna setuju, kirimkan form
            this.submit();
        }
    });
