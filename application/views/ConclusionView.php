<div class="container-fluid px-4 my-4">
    <h5 style="line-height: 1.5;" class="text-center fw-bold mb-5">
        ANALISIS SENTIMEN NETIZEN TERHADAP TIM NASIONAL INDONESIA U17 MENUJU PIALA DUNIA 2025 MENGGUNAKAN ALGORITMA NAÏVE BAYES BERBASIS WEB
    </h5>
    <div class="row align-items-center">
        <div class="col-md-4 text-center">
            <img src="<?= base_url('assets/images/timnas.jpg') ?>" class="img-fluid rounded" style="max-width: 320px;" alt="Timnas Indonesia">
        </div>

        <div class="col-md-8 pe-md-5">
            <p style="text-align: justify;">
                Penelitian ini dilakukan untuk menganalisis sentimen netizen terhadap keberhasilan Tim Nasional U17 Indonesia yang berhasil lolos ke Piala Dunia U17 2025 melalui jalur kualifikasi resmi, sebuah pencapaian bersejarah dalam dunia sepak bola nasional. Data penelitian diperoleh dari kolom komentar pada salah satu unggahan akun TikTok resmi @timnasindonesia, kemudian melalui serangkaian proses preprocessing dan dianalisis menggunakan algoritma Naïve Bayes yang diimplementasikan dengan bahasa pemrograman Python pada platform Google Colab.
<br><br>
Model Naïve Bayes yang dibangun mampu mencapai tingkat akurasi sebesar 84,85%, dengan performa yang sangat baik dalam mengklasifikasikan komentar positif, ditunjukkan oleh nilai precision sebesar 93%, recall sebesar 89%, dan F1-score sebesar 91%. Sementara itu, pada komentar negatif, performa model masih relatif kurang optimal dengan precision sebesar 50%, recall sebesar 60%, dan F1-score sebesar 55%. Berdasarkan hasil confusion matrix, model berhasil mengklasifikasikan 100 data sebagai True Positive dan 12 data sebagai True Negative, dengan 8 data False Positive serta 12 data False Negative. Secara keseluruhan, distribusi sentimen menunjukkan bahwa mayoritas komentar netizen terhadap pencapaian Timnas U17 bernada positif.
            </p>
        </div>
    </div>
</div>
