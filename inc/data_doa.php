<?php
/**
 * Data DOA — 12 kelompok pada kategori `doa`.
 *
 * 🚨 BERKAS INI DIHASILKAN OTOMATIS: jangan disunting dengan tangan.
 *    Sunting `stm_buat_data_doa.php` (root workspace) lalu jalankan `php stm_buat_data_doa.php`.
 *
 * Teks ayat Al-Qur'an diambil APA ADANYA dari `inc/data/quran.json` (Arab, latin, terjemahan
 * Kemenag). Doa dari hadits disertai nama kitab + nomor hadits; lafal yang hanya masyhur
 * (bukan hadits marfu') diberi tanda terus terang pada kolom `sumber`.
 */

const DOA_KELOMPOK = array (
  'doa-harian' => 
  array (
    'judul' => 'Doa Harian',
    'ikon' => 'tangan',
    'keterangan' => 'Doa sehari-hari: masuk dan keluar rumah, tidur, makan, masjid, pakaian, hujan, hingga doa untuk kedua orang tua.',
    'urutan' => 1,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Masuk Rumah',
        'arab' => 'بِسْمِ اللّٰهِ وَلَجْنَا، وَبِسْمِ اللّٰهِ خَرَجْنَا، وَعَلَى رَبِّنَا تَوَكَّلْنَا',
        'latin' => 'Bismillāhi walajnā, wa bismillāhi kharajnā, wa ‘alā rabbinā tawakkalnā.',
        'arti' => 'Dengan nama Allah kami masuk, dengan nama Allah kami keluar, dan hanya kepada Tuhan kami kami bertawakal.',
        'sumber' => 'HR. Abu Dawud no. 5096',
        'catatan' => 'Dibaca ketika masuk rumah, lalu memberi salam kepada penghuni rumah.',
      ),
      1 => 
      array (
        'judul' => 'Doa Keluar Rumah',
        'arab' => 'بِسْمِ اللّٰهِ، تَوَكَّلْتُ عَلَى اللّٰهِ، وَلَا حَوْلَ وَلَا قُوَّةَ إِلَّا بِاللّٰهِ',
        'latin' => 'Bismillāhi, tawakkaltu ‘alallāhi, wa lā ḥaula wa lā quwwata illā billāh.',
        'arti' => 'Dengan nama Allah, aku bertawakal kepada Allah. Tiada daya dan tiada kekuatan kecuali dengan pertolongan Allah.',
        'sumber' => 'HR. Abu Dawud no. 5095, Tirmidzi no. 3426',
        'catatan' => '',
      ),
      2 => 
      array (
        'judul' => 'Doa Sebelum Tidur',
        'arab' => 'بِسْمِكَ اللّٰهُمَّ أَمُوتُ وَأَحْيَا',
        'latin' => 'Bismika Allāhumma amūtu wa aḥyā.',
        'arti' => 'Dengan nama-Mu ya Allah, aku mati dan aku hidup.',
        'sumber' => 'HR. Bukhari no. 6324',
        'catatan' => 'Dibaca ketika berbaring, disunnahkan pula membaca Ayat Kursi dan tiga surah mu‘awwidzat.',
      ),
      3 => 
      array (
        'judul' => 'Doa Bangun Tidur',
        'arab' => 'اَلْحَمْدُ لِلّٰهِ الَّذِي أَحْيَانَا بَعْدَ مَا أَمَاتَنَا وَإِلَيْهِ النُّشُورُ',
        'latin' => 'Alḥamdulillāhil-lażī aḥyānā ba‘da mā amātanā wa ilaihin-nusyūr.',
        'arti' => 'Segala puji bagi Allah yang menghidupkan kami setelah mematikan kami, dan kepada-Nya kami dibangkitkan.',
        'sumber' => 'HR. Bukhari no. 6312',
        'catatan' => '',
      ),
      4 => 
      array (
        'judul' => 'Doa Masuk Kamar Mandi',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَعُوذُ بِكَ مِنَ الْخُبُثِ وَالْخَبَائِثِ',
        'latin' => 'Allāhumma innī a‘ūżu bika minal-khubuṡi wal-khabā’iṡ.',
        'arti' => 'Ya Allah, aku berlindung kepada-Mu dari setan jantan dan setan betina.',
        'sumber' => 'HR. Bukhari no. 142, Muslim no. 375',
        'catatan' => 'Dibaca sebelum masuk, dengan mendahulukan kaki kiri.',
      ),
      5 => 
      array (
        'judul' => 'Doa Keluar Kamar Mandi',
        'arab' => 'غُفْرَانَكَ',
        'latin' => 'Gufrānaka.',
        'arti' => 'Aku memohon ampunan-Mu.',
        'sumber' => 'HR. Abu Dawud no. 30, Tirmidzi no. 7',
        'catatan' => 'Dibaca setelah keluar, dengan mendahulukan kaki kanan.',
      ),
      6 => 
      array (
        'judul' => 'Doa Sebelum Makan',
        'arab' => 'اَللّٰهُمَّ بَارِكْ لَنَا فِيمَا رَزَقْتَنَا وَقِنَا عَذَابَ النَّارِ',
        'latin' => 'Allāhumma bārik lanā fīmā razaqtanā wa qinā ‘ażāban-nār.',
        'arti' => 'Ya Allah, berkahilah rezeki yang telah Engkau berikan kepada kami dan lindungilah kami dari azab neraka.',
        'sumber' => 'HR. Ibnu Majah no. 3261',
        'catatan' => 'Didahului membaca “Bismillah”. Bila lupa, baca: “Bismillāhi awwalahū wa ākhirah”.',
      ),
      7 => 
      array (
        'judul' => 'Doa Sesudah Makan',
        'arab' => 'اَلْحَمْدُ لِلّٰهِ الَّذِي أَطْعَمَنَا وَسَقَانَا وَجَعَلَنَا مُسْلِمِينَ',
        'latin' => 'Alḥamdulillāhil-lażī aṭ‘amanā wa saqānā wa ja‘alanā muslimīn.',
        'arti' => 'Segala puji bagi Allah yang telah memberi kami makan dan minum serta menjadikan kami orang-orang muslim.',
        'sumber' => 'HR. Abu Dawud no. 3850, Tirmidzi no. 3457',
        'catatan' => '',
      ),
      8 => 
      array (
        'judul' => 'Doa Masuk Masjid',
        'arab' => 'اَللّٰهُمَّ افْتَحْ لِي أَبْوَابَ رَحْمَتِكَ',
        'latin' => 'Allāhummaftaḥ lī abwāba raḥmatik.',
        'arti' => 'Ya Allah, bukakanlah untukku pintu-pintu rahmat-Mu.',
        'sumber' => 'HR. Muslim no. 713',
        'catatan' => 'Dibaca saat memasuki masjid dengan mendahulukan kaki kanan.',
      ),
      9 => 
      array (
        'judul' => 'Doa Keluar Masjid',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَسْأَلُكَ مِنْ فَضْلِكَ',
        'latin' => 'Allāhumma innī as’aluka min faḍlik.',
        'arti' => 'Ya Allah, sungguh aku memohon kepada-Mu sebagian dari karunia-Mu.',
        'sumber' => 'HR. Muslim no. 713',
        'catatan' => 'Dibaca saat keluar masjid dengan mendahulukan kaki kiri.',
      ),
      10 => 
      array (
        'judul' => 'Doa Setelah Adzan',
        'arab' => 'اَللّٰهُمَّ رَبَّ هٰذِهِ الدَّعْوَةِ التَّامَّةِ، وَالصَّلَاةِ الْقَائِمَةِ، آتِ مُحَمَّدًا الْوَسِيلَةَ وَالْفَضِيلَةَ، وَابْعَثْهُ مَقَامًا مَحْمُودًا الَّذِي وَعَدْتَهُ',
        'latin' => 'Allāhumma rabba hāżihid-da‘watit-tāmmati waṣ-ṣalātil-qā’imati, āti Muḥammadanil-wasīlata wal-faḍīlata, wab‘aṡhu maqāman maḥmūdanil-lażī wa‘adtah.',
        'arti' => 'Ya Allah, Tuhan pemilik seruan yang sempurna dan shalat yang ditegakkan, berikanlah kepada Nabi Muhammad kedudukan wasilah dan keutamaan, serta bangkitkanlah ia pada kedudukan terpuji yang telah Engkau janjikan.',
        'sumber' => 'HR. Bukhari no. 614, Muslim no. 384',
        'catatan' => 'Dibaca setelah menjawab adzan, lalu berdoa untuk Nabi dan memohon wasilah.',
      ),
      11 => 
      array (
        'judul' => 'Doa Bercermin',
        'arab' => 'اَللّٰهُمَّ كَمَا حَسَّنْتَ خَلْقِي فَحَسِّنْ خُلُقِي',
        'latin' => 'Allāhumma kamā ḥassanta khalqī faḥassin khuluqī.',
        'arti' => 'Ya Allah, sebagaimana Engkau telah memperindah bentuk tubuhku, maka perindahkanlah pula akhlakku.',
        'sumber' => 'HR. Ahmad; dinukil dalam kitab-kitab doa',
        'catatan' => 'Doa yang masyhur diamalkan; sanadnya diperbincangkan para ulama hadits.',
      ),
      12 => 
      array (
        'judul' => 'Doa Mengenakan Pakaian Baru',
        'arab' => 'اَللّٰهُمَّ لَكَ الْحَمْدُ أَنْتَ كَسَوْتَنِيهِ، أَسْأَلُكَ مِنْ خَيْرِهِ وَخَيْرِ مَا صُنِعَ لَهُ، وَأَعُوذُ بِكَ مِنْ شَرِّهِ وَشَرِّ مَا صُنِعَ لَهُ',
        'latin' => 'Allāhumma lakal-ḥamdu anta kasautanīh, as’aluka min khairihī wa khairi mā ṣuni‘a lah, wa a‘ūżu bika min syarrihī wa syarri mā ṣuni‘a lah.',
        'arti' => 'Ya Allah, segala puji bagi-Mu, Engkaulah yang memberiku pakaian ini. Aku memohon kepada-Mu kebaikannya dan kebaikan tujuan pembuatannya, serta aku berlindung kepada-Mu dari keburukannya dan keburukan tujuan pembuatannya.',
        'sumber' => 'HR. Abu Dawud no. 4020, Tirmidzi no. 1767',
        'catatan' => '',
      ),
      13 => 
      array (
        'judul' => 'Doa Memakai Pakaian',
        'arab' => 'اَلْحَمْدُ لِلّٰهِ الَّذِي كَسَانِي هٰذَا الثَّوْبَ وَرَزَقَنِيهِ مِنْ غَيْرِ حَوْلٍ مِنِّي وَلَا قُوَّةٍ',
        'latin' => 'Alḥamdulillāhil-lażī kasānī hāżaṡ-ṡauba wa razaqanīhi min gairi ḥaulin minnī wa lā quwwah.',
        'arti' => 'Segala puji bagi Allah yang telah memberiku pakaian ini dan menganugerahkannya kepadaku tanpa daya dan kekuatan dariku.',
        'sumber' => 'HR. Abu Dawud no. 4023, Tirmidzi no. 3458',
        'catatan' => '',
      ),
      14 => 
      array (
        'judul' => 'Doa Melepas Pakaian',
        'arab' => 'بِسْمِ اللّٰهِ',
        'latin' => 'Bismillāh.',
        'arti' => 'Dengan nama Allah.',
        'sumber' => 'HR. Thabrani (Al-Mu‘jam al-Ausath)',
        'catatan' => 'Membaca basmalah saat melepas pakaian adalah adab yang diajarkan agar aurat terjaga dari pandangan jin.',
      ),
      15 => 
      array (
        'judul' => 'Doa Saat Turun Hujan',
        'arab' => 'اَللّٰهُمَّ صَيِّبًا نَافِعًا',
        'latin' => 'Allāhumma ṣayyiban nāfi‘ā.',
        'arti' => 'Ya Allah, turunkanlah hujan yang bermanfaat.',
        'sumber' => 'HR. Bukhari no. 1032',
        'catatan' => '',
      ),
      16 => 
      array (
        'judul' => 'Doa Setelah Hujan Reda',
        'arab' => 'مُطِرْنَا بِفَضْلِ اللّٰهِ وَرَحْمَتِهِ',
        'latin' => 'Muṭirnā bifaḍlillāhi wa raḥmatih.',
        'arti' => 'Kita diturunkan hujan karena karunia dan rahmat Allah.',
        'sumber' => 'HR. Bukhari no. 846, Muslim no. 71',
        'catatan' => '',
      ),
      17 => 
      array (
        'judul' => 'Doa untuk Kedua Orang Tua',
        'arab' => 'رَبَّنَا اغْفِرْ لِيْ وَلِوَالِدَيَّ وَلِلْمُؤْمِنِيْنَ يَوْمَ يَقُوْمُ الْحِسَابُ ࣖ',
        'latin' => 'Rabbanagfir lī wa liwālidayya wa lil-mu\'minīna yauma yaqūmul-ḥisāb(u).',
        'arti' => 'Ya Tuhan kami, ampunilah aku, kedua orang tuaku, dan orang-orang mukmin pada hari diadakan perhitungan (hari Kiamat).”',
        'sumber' => 'QS. Ibrahim: 41',
        'catatan' => 'Dibaca dalam shalat setelah doa untuk diri sendiri; mencakup orang tua yang masih hidup maupun yang sudah wafat.',
      ),
      18 => 
      array (
        'judul' => 'Doa Masuk Pasar',
        'arab' => 'لَا إِلٰهَ إِلَّا اللّٰهُ وَحْدَهُ لَا شَرِيكَ لَهُ، لَهُ الْمُلْكُ وَلَهُ الْحَمْدُ، يُحْيِي وَيُمِيتُ، وَهُوَ حَيٌّ لَا يَمُوتُ، بِيَدِهِ الْخَيْرُ، وَهُوَ عَلَى كُلِّ شَيْءٍ قَدِيرٌ',
        'latin' => 'Lā ilāha illallāhu waḥdahū lā syarīka lah, lahul-mulku wa lahul-ḥamdu, yuḥyī wa yumītu, wa huwa ḥayyun lā yamūtu, biyadihil-khair, wa huwa ‘alā kulli syai’in qadīr.',
        'arti' => 'Tiada tuhan selain Allah, Yang Maha Esa, tiada sekutu bagi-Nya. Milik-Nya segala kerajaan dan pujian. Dia yang menghidupkan dan mematikan. Dia Mahahidup dan tidak akan mati. Di tangan-Nya segala kebaikan, dan Dia Mahakuasa atas segala sesuatu.',
        'sumber' => 'HR. Tirmidzi no. 3428, Ibnu Majah no. 2235',
        'catatan' => '',
      ),
    ),
  ),
  'doa-rezeki' => 
  array (
    'judul' => 'Doa Rezeki',
    'ikon' => 'bintang',
    'keterangan' => 'Doa memohon rezeki halal dan berkah: berangkat kerja, melunasi utang, hingga terhindar dari harta haram.',
    'urutan' => 2,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Berangkat Kerja',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَعُوذُ بِكَ أَنْ أَضِلَّ أَوْ أُضَلَّ، أَوْ أَزِلَّ أَوْ أُزَلَّ، أَوْ أَظْلِمَ أَوْ أُظْلَمَ، أَوْ أَجْهَلَ أَوْ يُجْهَلَ عَلَيَّ',
        'latin' => 'Allāhumma innī a‘ūżu bika an aḍilla au uḍalla, au azilla au uzalla, au aẓlima au uẓlama, au ajhala au yujhala ‘alayya.',
        'arti' => 'Ya Allah, aku berlindung kepada-Mu dari tersesat atau disesatkan, dari tergelincir atau digelincirkan, dari menzalimi atau dizalimi, serta dari berbuat bodoh atau dibodohi.',
        'sumber' => 'HR. Abu Dawud no. 5094, Tirmidzi no. 3427',
        'catatan' => 'Dibaca ketika keluar rumah menuju tempat kerja, setelah doa keluar rumah.',
      ),
      1 => 
      array (
        'judul' => 'Doa Mudah Raih Rezeki',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَسْأَلُكَ عِلْمًا نَافِعًا، وَرِزْقًا طَيِّبًا، وَعَمَلًا مُتَقَبَّلًا',
        'latin' => 'Allāhumma innī as’aluka ‘ilman nāfi‘ā, wa rizqan ṭayyibā, wa ‘amalan mutaqabbalā.',
        'arti' => 'Ya Allah, aku memohon kepada-Mu ilmu yang bermanfaat, rezeki yang baik, dan amal yang diterima.',
        'sumber' => 'HR. Ibnu Majah no. 925',
        'catatan' => 'Diamalkan setelah shalat Subuh, sebelum memulai usaha dan pekerjaan.',
      ),
      2 => 
      array (
        'judul' => 'Doa Mudah Urusan',
        'arab' => 'اَللّٰهُمَّ لَا سَهْلَ إِلَّا مَا جَعَلْتَهُ سَهْلًا، وَأَنْتَ تَجْعَلُ الْحَزْنَ إِذَا شِئْتَ سَهْلًا',
        'latin' => 'Allāhumma lā sahla illā mā ja‘altahū sahlā, wa anta taj‘alul-ḥazna iżā syi’ta sahlā.',
        'arti' => 'Ya Allah, tidak ada yang mudah kecuali apa yang Engkau jadikan mudah, dan Engkau menjadikan kesulitan — bila Engkau kehendaki — menjadi mudah.',
        'sumber' => 'HR. Ibnu Hibban & Ibnu Sunni; dinukil Imam Nawawi dalam Al-Adzkar',
        'catatan' => '',
      ),
      3 => 
      array (
        'judul' => 'Doa Agar Bisa Membayar Hutang',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَعُوذُ بِكَ مِنَ الْهَمِّ وَالْحَزَنِ، وَالْعَجْزِ وَالْكَسَلِ، وَالْبُخْلِ وَالْجُبْنِ، وَضَلَعِ الدَّيْنِ وَغَلَبَةِ الرِّجَالِ',
        'latin' => 'Allāhumma innī a‘ūżu bika minal-hammi wal-ḥazan, wal-‘ajzi wal-kasal, wal-bukhli wal-jubn, wa ḍala‘id-daini wa galabatir-rijāl.',
        'arti' => 'Ya Allah, aku berlindung kepada-Mu dari rasa gelisah dan sedih, dari kelemahan dan kemalasan, dari kekikiran dan sifat pengecut, dari beban berat utang dan dari tekanan orang lain.',
        'sumber' => 'HR. Bukhari no. 2893, Abu Dawud no. 1555',
        'catatan' => 'Doa yang diajarkan Rasulullah kepada Abu Umamah ketika ia gelisah karena utang.',
      ),
      4 => 
      array (
        'judul' => 'Doa Terhindar dari Lilitan Hutang',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَسْأَلُكَ الْهُدَى وَالتُّقَى وَالْعَفَافَ وَالْغِنَى',
        'latin' => 'Allāhumma innī as’alukal-hudā wat-tuqā wal-‘afāfa wal-ginā.',
        'arti' => 'Ya Allah, aku memohon kepada-Mu petunjuk, ketakwaan, keterjagaan diri dari yang haram, dan kecukupan.',
        'sumber' => 'HR. Muslim no. 2721',
        'catatan' => 'Doa agar hidup cukup dan tidak bergantung pada utang maupun belas kasih orang lain.',
      ),
      5 => 
      array (
        'judul' => 'Doa Terhindar dari Harta Haram',
        'arab' => 'اَللّٰهُمَّ اكْفِنِي بِحَلَالِكَ عَنْ حَرَامِكَ، وَأَغْنِنِي بِفَضْلِكَ عَمَّنْ سِوَاكَ',
        'latin' => 'Allāhummakfinī biḥalālika ‘an ḥarāmika, wa agninī bifaḍlika ‘amman siwāk.',
        'arti' => 'Ya Allah, cukupkanlah aku dengan yang halal dari-Mu sehingga terhindar dari yang haram, dan kayakanlah aku dengan karunia-Mu sehingga tidak bergantung kepada selain-Mu.',
        'sumber' => 'HR. Tirmidzi no. 3563',
        'catatan' => '',
      ),
      6 => 
      array (
        'judul' => 'Doa Saat Mengalami Kerugian',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَعُوذُ بِكَ مِنْ زَوَالِ نِعْمَتِكَ، وَتَحَوُّلِ عَافِيَتِكَ، وَفُجَاءَةِ نِقْمَتِكَ، وَجَمِيعِ سَخَطِكَ',
        'latin' => 'Allāhumma innī a‘ūżu bika min zawāli ni‘matik, wa taḥawwuli ‘āfiyatik, wa fujā’ati niqmatik, wa jamī‘i sakhaṭik.',
        'arti' => 'Ya Allah, aku berlindung kepada-Mu dari hilangnya nikmat-Mu, berubahnya kesehatan dan kebaikan yang Engkau berikan, datangnya siksa-Mu secara tiba-tiba, dan dari segala kemurkaan-Mu.',
        'sumber' => 'HR. Muslim no. 2739',
        'catatan' => 'Dibaca ketika usaha merugi atau nikmat yang pernah dinikmati berkurang.',
      ),
      7 => 
      array (
        'judul' => 'Doa Rezeki Jelang Pensiun',
        'arab' => 'فَسَقٰى لَهُمَا ثُمَّ تَوَلّٰىٓ اِلَى الظِّلِّ فَقَالَ رَبِّ اِنِّيْ لِمَآ اَنْزَلْتَ اِلَيَّ مِنْ خَيْرٍ فَقِيْرٌ',
        'latin' => 'Fasaqā lahumā ṡumma tawallā ilaẓ-ẓilli faqāla rabbi innī limā anzalta ilayya min khairin faqīr(un).',
        'arti' => 'Maka, dia (Musa) memberi minum (ternak) kedua perempuan itu. Dia kemudian berpindah ke tempat yang teduh, lalu berdoa, “Ya Tuhanku, sesungguhnya aku sangat memerlukan suatu kebaikan (rezeki) yang Engkau turunkan kepadaku.”',
        'sumber' => 'QS. Al-Qashash: 24',
        'catatan' => 'Doa Nabi Musa ketika sangat membutuhkan kebaikan; diamalkan saat penghasilan berkurang menjelang pensiun atau usia senja.',
      ),
    ),
  ),
  'doa-tolak-bala' => 
  array (
    'judul' => 'Doa Tolak Bala',
    'ikon' => 'tameng',
    'keterangan' => 'Doa perlindungan dari bencana, musibah, kezaliman, gempa, petir, hujan lebat, dan gangguan yang tidak disukai.',
    'urutan' => 3,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Keselamatan Anak dan Keturunan',
        'arab' => 'فَلَمَّا وَضَعَتْهَا قَالَتْ رَبِّ اِنِّيْ وَضَعْتُهَآ اُنْثٰىۗ وَاللّٰهُ اَعْلَمُ بِمَا وَضَعَتْۗ وَلَيْسَ الذَّكَرُ كَالْاُنْثٰى ۚ وَاِنِّيْ سَمَّيْتُهَا مَرْيَمَ وَاِنِّيْٓ اُعِيْذُهَا بِكَ وَذُرِّيَّتَهَا مِنَ الشَّيْطٰنِ الرَّجِيْمِ',
        'latin' => 'Falammā waḍa‘athā qālat rabbi innī waḍa‘tuhā unṡā, wallāhu a‘lamu bimā waḍa‘at, wa laisaż-żakaru kal-unṡā, wa innī sammaituhā maryama wa innī u‘īżuhā bika wa żurriyyatahā minasy-syaiṭānir-rajīm(i).',
        'arti' => 'Ketika melahirkannya, dia berkata, “Wahai Tuhanku, aku telah melahirkan anak perempuan.” Padahal, Allah lebih tahu apa yang dia (istri Imran) lahirkan. “Laki-laki tidak sama dengan perempuan. Aku memberinya nama Maryam serta memohon perlindungan-Mu untuknya dan anak cucunya dari setan yang terkutuk.”',
        'sumber' => 'QS. Ali Imran: 36',
        'catatan' => 'Doa Sayyidah Hannah (ibunda Maryam) untuk memohon perlindungan bagi anak dan keturunannya dari gangguan setan.',
      ),
      1 => 
      array (
        'judul' => 'Doa Perlindungan dari Berbagai Bencana',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَعُوذُ بِكَ مِنْ جَهْدِ الْبَلَاءِ، وَدَرَكِ الشَّقَاءِ، وَسُوءِ الْقَضَاءِ، وَشَمَاتَةِ الْأَعْدَاءِ',
        'latin' => 'Allāhumma innī a‘ūżu bika min jahdil-balā’i, wa darakiṣy-syaqā’i, wa sū’il-qaḍā’i, wa syamātatil-a‘dā’.',
        'arti' => 'Ya Allah, aku berlindung kepada-Mu dari beratnya cobaan, dari tertimpa kesengsaraan, dari takdir yang buruk, dan dari kegembiraan musuh atas musibah yang menimpaku.',
        'sumber' => 'HR. Bukhari no. 6347, Muslim no. 2707',
        'catatan' => '',
      ),
      2 => 
      array (
        'judul' => 'Doa Saat Disergap Galau dan Susah',
        'arab' => 'اَللّٰهُمَّ إِنِّي عَبْدُكَ، وَابْنُ عَبْدِكَ، وَابْنُ أَمَتِكَ، نَاصِيَتِي بِيَدِكَ، مَاضٍ فِيَّ حُكْمُكَ، عَدْلٌ فِيَّ قَضَاؤُكَ، أَسْأَلُكَ بِكُلِّ اسْمٍ هُوَ لَكَ، سَمَّيْتَ بِهِ نَفْسَكَ، أَوْ أَنْزَلْتَهُ فِي كِتَابِكَ، أَوْ عَلَّمْتَهُ أَحَدًا مِنْ خَلْقِكَ، أَوِ اسْتَأْثَرْتَ بِهِ فِي عِلْمِ الْغَيْبِ عِنْدَكَ، أَنْ تَجْعَلَ الْقُرْآنَ رَبِيعَ قَلْبِي، وَنُورَ صَدْرِي، وَجَلَاءَ حُزْنِي، وَذَهَابَ هَمِّي',
        'latin' => 'Allāhumma innī ‘abduka, wabnu ‘abdika, wabnu amatika, nāṣiyatī biyadika, māḍin fīya ḥukmuka, ‘adlun fīya qaḍā’uka, as’aluka bikullismin huwa laka, sammaita bihī nafsaka, au anzaltahū fī kitābika, au ‘allamtahū aḥadan min khalqika, awista’ṡarta bihī fī ‘ilmil-gaibi ‘indaka, an taj‘alal-qur’āna rabī‘a qalbī, wa nūra ṣadrī, wa jalā’a ḥuznī, wa żahāba hammī.',
        'arti' => 'Ya Allah, aku adalah hamba-Mu, anak dari hamba laki-laki-Mu dan anak dari hamba perempuan-Mu. Ubun-ubunku di tangan-Mu, keputusan-Mu berlaku atasku, dan takdir-Mu adil terhadapku. Aku memohon kepada-Mu dengan setiap nama yang Engkau miliki — yang Engkau namakan diri-Mu dengannya, atau Engkau turunkan dalam kitab-Mu, atau Engkau ajarkan kepada salah seorang makhluk-Mu, atau Engkau simpan dalam ilmu gaib di sisi-Mu — agar Engkau menjadikan Al-Qur’an sebagai penyejuk hatiku, cahaya dadaku, penghilang kesedihanku, dan pelenyap kegelisahanku.',
        'sumber' => 'HR. Ahmad no. 3712; dinilai hasan sebagian ulama',
        'catatan' => 'Dibaca berulang saat hati gelisah, sedih, atau menghadapi persoalan berat.',
      ),
      3 => 
      array (
        'judul' => 'Doa Selamat Dunia dan Akhirat',
        'arab' => 'وَمِنْهُمْ مَّنْ يَّقُوْلُ رَبَّنَآ اٰتِنَا فِى الدُّنْيَا حَسَنَةً وَّفِى الْاٰخِرَةِ حَسَنَةً وَّقِنَا عَذَابَ النَّارِ',
        'latin' => 'Wa minhum may yaqūlu rabbanā ātinā fid-dun-yā ḥasanataw wa fil-ākhirati ḥasanataw wa qinā ‘ażāban-nār(i).',
        'arti' => 'Di antara mereka ada juga yang berdoa, “Ya Tuhan kami, berilah kami kebaikan di dunia dan kebaikan di akhirat serta lindungilah kami dari azab neraka.”',
        'sumber' => 'QS. Al-Baqarah: 201; diamalkan Rasulullah (HR. Bukhari no. 6389)',
        'catatan' => '',
      ),
      4 => 
      array (
        'judul' => 'Doa Selamat dan Tolak Bala',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَسْأَلُكَ الْعَفْوَ وَالْعَافِيَةَ فِي الدُّنْيَا وَالْآخِرَةِ، اَللّٰهُمَّ إِنِّي أَسْأَلُكَ الْعَفْوَ وَالْعَافِيَةَ فِي دِينِي وَدُنْيَايَ وَأَهْلِي وَمَالِي، اَللّٰهُمَّ اسْتُرْ عَوْرَاتِي وَآمِنْ رَوْعَاتِي، اَللّٰهُمَّ احْفَظْنِي مِنْ بَيْنِ يَدَيَّ وَمِنْ خَلْفِي وَعَنْ يَمِينِي وَعَنْ شِمَالِي وَمِنْ فَوْقِي، وَأَعُوذُ بِعَظَمَتِكَ أَنْ أُغْتَالَ مِنْ تَحْتِي',
        'latin' => 'Allāhumma innī as’alukal-‘afwa wal-‘āfiyata fid-dun-yā wal-ākhirah, Allāhumma innī as’alukal-‘afwa wal-‘āfiyata fī dīnī wa dun-yāya wa ahlī wa mālī, Allāhummas-tur ‘aurātī wa āmin rau‘ātī, Allāhummaḥfaẓnī min baini yadayya wa min khalfī wa ‘an yamīnī wa ‘an syimālī wa min fauqī, wa a‘ūżu bi‘aẓamatika an ugtāla min taḥtī.',
        'arti' => 'Ya Allah, aku memohon kepada-Mu ampunan dan keselamatan di dunia dan akhirat. Ya Allah, aku memohon kepada-Mu ampunan dan keselamatan dalam agama, dunia, keluarga, dan hartaku. Ya Allah, tutupilah cela-celaku dan tenangkanlah aku dari rasa takut. Ya Allah, peliharalah aku dari depan, dari belakang, dari kanan, dari kiri, dan dari atasku, dan aku berlindung dengan keagungan-Mu dari disambar dari bawahku.',
        'sumber' => 'HR. Abu Dawud no. 5074, Ibnu Majah no. 3871',
        'catatan' => 'Dibaca pagi dan petang sebagai doa perlindungan menyeluruh.',
      ),
      5 => 
      array (
        'judul' => 'Doa Saat Tertimpa Musibah',
        'arab' => 'إِنَّا لِلّٰهِ وَإِنَّا إِلَيْهِ رَاجِعُونَ، اَللّٰهُمَّ أْجُرْنِي فِي مُصِيبَتِي وَأَخْلِفْ لِي خَيْرًا مِنْهَا',
        'latin' => 'Innā lillāhi wa innā ilaihi rāji‘ūn, Allāhumma’jurnī fī muṣībatī wa akhlif lī khairan minhā.',
        'arti' => 'Sesungguhnya kami milik Allah dan kepada-Nya kami kembali. Ya Allah, berilah aku pahala atas musibahku dan gantikanlah untukku dengan sesuatu yang lebih baik darinya.',
        'sumber' => 'QS. Al-Baqarah: 156; HR. Muslim no. 918',
        'catatan' => '',
      ),
      6 => 
      array (
        'judul' => 'Doa Terhindar dari Kezaliman',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَعُوذُ بِكَ مِنَ الْفَقْرِ وَالْقِلَّةِ وَالذِّلَّةِ، وَأَعُوذُ بِكَ مِنْ أَنْ أَظْلِمَ أَوْ أُظْلَمَ',
        'latin' => 'Allāhumma innī a‘ūżu bika minal-faqri wal-qillati waż-żillah, wa a‘ūżu bika min an aẓlima au uẓlam.',
        'arti' => 'Ya Allah, aku berlindung kepada-Mu dari kefakiran, kekurangan, dan kehinaan; dan aku berlindung kepada-Mu dari menzalimi orang lain atau dizalimi.',
        'sumber' => 'HR. Abu Dawud no. 1544, Nasa’i no. 5465',
        'catatan' => '',
      ),
      7 => 
      array (
        'judul' => 'Doa Saat Gempa Bumi',
        'arab' => 'بِسْمِ اللّٰهِ الَّذِي لَا يَضُرُّ مَعَ اسْمِهِ شَيْءٌ فِي الْأَرْضِ وَلَا فِي السَّمَاءِ، وَهُوَ السَّمِيعُ الْعَلِيمُ',
        'latin' => 'Bismillāhil-lażī lā yaḍurru ma‘asmihī syai’un fil-arḍi wa lā fis-samā’i, wa huwas-samī‘ul-‘alīm.',
        'arti' => 'Dengan nama Allah yang tidak ada sesuatu pun dapat memberi mudarat bersama nama-Nya, baik di bumi maupun di langit. Dia Maha Mendengar lagi Maha Mengetahui.',
        'sumber' => 'HR. Abu Dawud no. 5088, Tirmidzi no. 3388',
        'catatan' => 'Dibaca tiga kali setiap pagi dan petang sebagai perlindungan; diamalkan berulang ketika terjadi gempa atau dikhawatirkan bencana.',
      ),
      8 => 
      array (
        'judul' => 'Doa Saat Mendengar Petir',
        'arab' => 'اَللّٰهُمَّ لَا تَقْتُلْنَا بِغَضَبِكَ، وَلَا تُهْلِكْنَا بِعَذَابِكَ، وَعَافِنَا قَبْلَ ذٰلِكَ',
        'latin' => 'Allāhumma lā taqtulnā bigaḍabika, wa lā tuhliknā bi‘ażābika, wa ‘āfinā qabla żālik.',
        'arti' => 'Ya Allah, janganlah Engkau mematikan kami dengan kemurkaan-Mu, jangan binasakan kami dengan siksa-Mu, dan selamatkanlah kami sebelum itu.',
        'sumber' => 'HR. Tirmidzi no. 3450, Ahmad',
        'catatan' => '',
      ),
      9 => 
      array (
        'judul' => 'Doa Saat Hujan Dikhawatirkan Banjir',
        'arab' => 'اَللّٰهُمَّ حَوَالَيْنَا وَلَا عَلَيْنَا، اَللّٰهُمَّ عَلَى الْآكَامِ وَالْجِبَالِ وَالْآجَامِ وَالظِّرَابِ وَالْأَوْدِيَةِ وَمَنَابِتِ الشَّجَرِ',
        'latin' => 'Allāhumma ḥawālainā wa lā ‘alainā, Allāhumma ‘alal-ākāmi wal-jibāli wal-ājāmi waẓ-ẓirābi wal-audiyati wa manābitisy-syajar.',
        'arti' => 'Ya Allah, turunkanlah hujan di sekitar kami, bukan untuk mencelakai kami. Ya Allah, turunkanlah pada dataran tinggi, gunung-gunung, bukit-bukit, lembah-lembah, dan tempat tumbuhnya pepohonan.',
        'sumber' => 'HR. Bukhari no. 1013, Muslim no. 897',
        'catatan' => 'Doa yang dibaca Rasulullah ketika hujan turun terus-menerus hingga dikhawatirkan merusak.',
      ),
      10 => 
      array (
        'judul' => 'Doa Melihat Hal yang Tidak Disukai',
        'arab' => 'أَعُوذُ بِاللّٰهِ مِنَ الشَّيْطَانِ وَمِنْ شَرِّ مَا رَأَيْتُ',
        'latin' => 'A‘ūżu billāhi minasy-syaiṭāni wa min syarri mā ra’ait.',
        'arti' => 'Aku berlindung kepada Allah dari setan dan dari keburukan apa yang aku lihat.',
        'sumber' => 'HR. Muslim no. 2261',
        'catatan' => 'Dibaca saat melihat atau memimpikan sesuatu yang tidak menyenangkan (pertanda buruk), lalu tidak menceritakannya kepada orang lain.',
      ),
    ),
  ),
  'doa-kesehatan' => 
  array (
    'judul' => 'Doa Kesehatan',
    'ikon' => 'hati',
    'keterangan' => 'Doa memohon kesembuhan, kesehatan badan, perlindungan dari wabah, dan gangguan penyakit ‘ain.',
    'urutan' => 4,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Kesembuhan Diri Sendiri',
        'arab' => 'اَللّٰهُمَّ رَبَّ النَّاسِ، أَذْهِبِ الْبَاسَ، اشْفِ أَنْتَ الشَّافِي، لَا شَافِيَ إِلَّا أَنْتَ',
        'latin' => 'Allāhumma rabban-nās, ażhibil-ba’sa, isyfi antasy-syāfī, lā syāfiya illā ant.',
        'arti' => 'Ya Allah, Tuhan seluruh manusia, hilangkanlah penyakit ini. Sembuhkanlah, Engkaulah Yang Maha Menyembuhkan. Tiada penyembuh selain Engkau.',
        'sumber' => 'HR. Bukhari no. 5675, Muslim no. 2191',
        'catatan' => 'Dibaca sambil mengusap bagian tubuh yang sakit dengan tangan kanan.',
      ),
      1 => 
      array (
        'judul' => 'Doa Menjenguk Orang Sakit',
        'arab' => 'أَسْأَلُ اللّٰهَ الْعَظِيمَ رَبَّ الْعَرْشِ الْعَظِيمِ أَنْ يَشْفِيَكَ',
        'latin' => 'As’alullāhal-‘aẓīma rabbal-‘arsyil-‘aẓīmi an yasyfiyak.',
        'arti' => 'Aku memohon kepada Allah Yang Maha Agung, Tuhan Arasy yang agung, agar Dia menyembuhkanmu.',
        'sumber' => 'HR. Abu Dawud no. 3106, Tirmidzi no. 2083',
        'catatan' => 'Dibaca tujuh kali di sisi orang sakit; bagi yang sakit sendiri, ganti “yasyfiyak” dengan “yasyfiyanī”.',
      ),
      2 => 
      array (
        'judul' => 'Doa Mohon Senantiasa Sehat',
        'arab' => 'اَللّٰهُمَّ عَافِنِي فِي بَدَنِي، اَللّٰهُمَّ عَافِنِي فِي سَمْعِي، اَللّٰهُمَّ عَافِنِي فِي بَصَرِي، لَا إِلٰهَ إِلَّا أَنْتَ',
        'latin' => 'Allāhumma ‘āfinī fī badanī, Allāhumma ‘āfinī fī sam‘ī, Allāhumma ‘āfinī fī baṣarī, lā ilāha illā ant.',
        'arti' => 'Ya Allah, sehatkanlah tubuhku. Ya Allah, sehatkanlah pendengaranku. Ya Allah, sehatkanlah penglihatanku. Tiada tuhan selain Engkau.',
        'sumber' => 'HR. Abu Dawud no. 5090',
        'catatan' => 'Dibaca tiga kali pada pagi dan petang.',
      ),
      3 => 
      array (
        'judul' => 'Doa Terhindar dari Wabah dan Penyakit Berat',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَعُوذُ بِكَ مِنَ الْبَرَصِ وَالْجُنُونِ وَالْجُذَامِ وَمِنْ سَيِّئِ الْأَسْقَامِ',
        'latin' => 'Allāhumma innī a‘ūżu bika minal-baraṣi wal-junūni wal-judżāmi wa min sayyi’il-asqām.',
        'arti' => 'Ya Allah, aku berlindung kepada-Mu dari penyakit lepra, gila, kusta, dan dari segala penyakit yang buruk.',
        'sumber' => 'HR. Abu Dawud no. 1554, Ahmad',
        'catatan' => 'Termasuk doa perlindungan dari wabah penyakit menular.',
      ),
      4 => 
      array (
        'judul' => 'Doa Terhindar dari Penyakit ‘Ain',
        'arab' => 'قُلْ هُوَ اللّٰهُ اَحَدٌۚ
اَللّٰهُ الصَّمَدُۚ
لَمْ يَلِدْ وَلَمْ يُوْلَدْۙ
وَلَمْ يَكُنْ لَّهٗ كُفُوًا اَحَدٌ ࣖ
قُلْ اَعُوْذُ بِرَبِّ الْفَلَقِۙ
مِنْ شَرِّ مَا خَلَقَۙ
وَمِنْ شَرِّ غَاسِقٍ اِذَا وَقَبَۙ
وَمِنْ شَرِّ النَّفّٰثٰتِ فِى الْعُقَدِۙ
وَمِنْ شَرِّ حَاسِدٍ اِذَا حَسَدَ ࣖ
قُلْ اَعُوْذُ بِرَبِّ النَّاسِۙ
مَلِكِ النَّاسِۙ
اِلٰهِ النَّاسِۙ
مِنْ شَرِّ الْوَسْوَاسِ ەۙ الْخَنَّاسِۖ
الَّذِيْ يُوَسْوِسُ فِيْ صُدُوْرِ النَّاسِۙ
مِنَ الْجِنَّةِ وَالنَّاسِ ࣖ',
        'latin' => 'Qul huwallāhu aḥad(un).
Allāhuṣ-ṣamad(u).
Lam yalid wa lam yūlad.
Wa lam yakul lahū kufuwan aḥad(un).
Qul a‘ūżu birabbil-falaq(i).
Min syarri mā khalaq(a).
Wa min syarri gāsiqin iżā waqab(a).
Wa min syarrin-naffāṡāti fil-‘uqad(i).
Wa min syarri ḥāsidin iżā ḥasad(a).
Qul a‘ūżu birabbin-nās(i).
Malikin-nās(i).
Ilāhin-nās(i).
Min syarril-waswāsil-khannās(i).
Allażī yuwaswisu fī ṣudūrin-nās(i).
Minal jinnati wan-nās(i).',
        'arti' => 'Katakanlah (Nabi Muhammad), “Dialah Allah Yang Maha Esa.
Allah tempat meminta segala sesuatu.
Dia tidak beranak dan tidak pula diperanakkan
serta tidak ada sesuatu pun yang setara dengan-Nya.”
Katakanlah (Nabi Muhammad), “Aku berlindung kepada Tuhan yang (menjaga) fajar (subuh)
dari kejahatan (makhluk yang) Dia ciptakan,
dari kejahatan malam apabila telah gelap gulita,
dari kejahatan perempuan-perempuan (penyihir) yang meniup pada buhul-buhul (talinya),
dan dari kejahatan orang yang dengki apabila dia dengki.”
Katakanlah (Nabi Muhammad), “Aku berlindung kepada Tuhan manusia,
raja manusia,
sembahan manusia
dari kejahatan (setan) pembisik yang bersembunyi
yang membisikkan (kejahatan) ke dalam dada manusia,
dari (golongan) jin dan manusia.”',
        'sumber' => 'HR. Bukhari no. 5017, Abu Dawud no. 5082',
        'catatan' => 'Ruqyah dengan tiga surah mu‘awwidzat (Al-Ikhlas, Al-Falaq, An-Nas) dibaca tiga kali pada pagi dan petang, lalu ditiupkan pada kedua telapak tangan dan diusapkan ke seluruh badan.',
      ),
    ),
  ),
  'doa-perjalanan' => 
  array (
    'judul' => 'Doa Perjalanan',
    'ikon' => 'panah',
    'keterangan' => 'Doa naik kendaraan, berlayar, singgah di tengah perjalanan, dan mendoakan orang yang akan bepergian.',
    'urutan' => 5,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Naik Kendaraan',
        'arab' => 'لِتَسْتَوٗا عَلٰى ظُهُوْرِهٖ ثُمَّ تَذْكُرُوْا نِعْمَةَ رَبِّكُمْ اِذَا اسْتَوَيْتُمْ عَلَيْهِ وَتَقُوْلُوْا سُبْحٰنَ الَّذِيْ سَخَّرَ لَنَا هٰذَا وَمَا كُنَّا لَهٗ مُقْرِنِيْنَۙ
وَاِنَّآ اِلٰى رَبِّنَا لَمُنْقَلِبُوْنَ',
        'latin' => 'Litastawū ‘alā ẓuhūrihī ṡumma tażkurū ni‘mata rabbikum iżastawaitum ‘alaihi wa taqūlū subḥānal-lażī sakhkhara lanā hāżā wa mā kunnā lahū muqrinīn(a).
Wa innā ilā rabbinā lamunqalibūn(a).',
        'arti' => 'agar kamu dapat duduk di atas punggungnya. Kemudian jika kamu sudah duduk (di atas punggung)-nya, kamu akan mengingat nikmat Tuhanmu dan mengucapkan, “Maha Suci Zat yang telah menundukkan (semua) ini bagi kami, padahal kami sebelumnya tidak mampu menguasainya.
Sesungguhnya kami pasti akan kembali kepada Tuhan kami.”',
        'sumber' => 'QS. Az-Zukhruf: 13–14; HR. Muslim no. 1342',
        'catatan' => 'Dibaca ketika telah duduk di atas kendaraan (mobil, motor, pesawat, kereta), lalu membaca “Subḥānallāhi subḥānallāhi subḥānallāhi, Allāhu akbar…”.',
      ),
      1 => 
      array (
        'judul' => 'Doa Naik Kapal atau Berlayar',
        'arab' => '۞ وَقَالَ ارْكَبُوْا فِيْهَا بِسْمِ اللّٰهِ مَجْرٰ۪ىهَا وَمُرْسٰىهَا ۗاِنَّ رَبِّيْ لَغَفُوْرٌ رَّحِيْمٌ',
        'latin' => 'Wa qālarkabū fīhā bismillāhi majrêhā wa mursāhā, inna rabbī lagafūrur raḥīm(un).',
        'arti' => 'Dia (Nuh) berkata, “Naiklah kamu semua ke dalamnya (bahtera) dengan (menyebut) nama Allah pada waktu berlayar dan berlabuhnya! Sesungguhnya Tuhanku benar-benar Maha Pengampun lagi Maha Penyayang.”',
        'sumber' => 'QS. Hud: 41',
        'catatan' => 'Doa Nabi Nuh ketika menaiki kapal; diamalkan juga oleh Rasulullah saat menaiki tunggangan menuju perang.',
      ),
      2 => 
      array (
        'judul' => 'Doa Berhenti di Sela Perjalanan',
        'arab' => 'أَعُوذُ بِكَلِمَاتِ اللّٰهِ التَّامَّاتِ مِنْ شَرِّ مَا خَلَقَ',
        'latin' => 'A‘ūżu bikalimātillāhit-tāmmāti min syarri mā khalaq.',
        'arti' => 'Aku berlindung dengan kalimat-kalimat Allah yang sempurna dari keburukan makhluk yang Dia ciptakan.',
        'sumber' => 'HR. Muslim no. 2708',
        'catatan' => 'Dibaca saat singgah di suatu tempat (penginapan, rest area, rumah saudara); dengan izin Allah tidak ada yang membahayakan.',
      ),
      3 => 
      array (
        'judul' => 'Doa Mendoakan Orang yang Akan Bepergian',
        'arab' => 'أَسْتَوْدِعُ اللّٰهَ دِينَكَ، وَأَمَانَتَكَ، وَخَوَاتِيمَ عَمَلِكَ',
        'latin' => 'Astawdi‘ullāha dīnaka, wa amānataka, wa khawātīma ‘amalik.',
        'arti' => 'Aku menitipkan agamamu, amanahmu, dan akhir dari amal-amalmu kepada Allah.',
        'sumber' => 'HR. Tirmidzi no. 3443, Abu Dawud no. 2600',
        'catatan' => 'Diucapkan kepada orang yang hendak bepergian; bagi yang pergi, disunnahkan mendahului dengan salam dan berpamitan.',
      ),
    ),
  ),
  'doa-ilmu' => 
  array (
    'judul' => 'Doa Ilmu',
    'ikon' => 'buku',
    'keterangan' => 'Doa niat dan adab mencari ilmu: sebelum dan sesudah belajar, mudah hafal, menjawab ujian, hingga penutup majelis.',
    'urutan' => 6,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Niat Belajar dan Mengajar',
        'arab' => 'نَوَيْتُ التَّعَلُّمَ وَالتَّعْلِيمَ لِوَجْهِ اللّٰهِ الْكَرِيمِ، فَتَقَبَّلْ مِنِّي إِنَّكَ أَنْتَ السَّمِيعُ الْعَلِيمُ',
        'latin' => 'Nawaitu at-ta‘alluma wat-ta‘līma liwajhillāhil-karīm, fa taqabbal minnī innaka antas-samī‘ul-‘alīm.',
        'arti' => 'Aku berniat belajar dan mengajar karena mengharap wajah Allah Yang Maha Mulia; maka terimalah dariku, sungguh Engkau Maha Mendengar lagi Maha Mengetahui.',
        'sumber' => 'Lafal niat yang lazim diamalkan di pesantren (bukan hadits marfu‘)',
        'catatan' => 'Niat letaknya di hati; melafalkan niat seperti ini hanya membantu menghadirkan kesadaran sebelum belajar atau mengajar.',
      ),
      1 => 
      array (
        'judul' => 'Doa Sebelum Belajar',
        'arab' => 'فَتَعٰلَى اللّٰهُ الْمَلِكُ الْحَقُّۚ وَلَا تَعْجَلْ بِالْقُرْاٰنِ مِنْ قَبْلِ اَنْ يُّقْضٰٓى اِلَيْكَ وَحْيُهٗ ۖوَقُلْ رَّبِّ زِدْنِيْ عِلْمًا',
        'latin' => 'Fa ta‘ālallāhul-malikul-ḥaqq(u), wa lā ta‘jal bil-qur\'āni min qabli ay yuqḍā ilaika waḥyuh(ū), wa qur rabbi zidnī ‘ilmā(n).',
        'arti' => 'Maha Tinggi Allah, Raja yang sebenar-benarnya. Janganlah engkau (Nabi Muhammad) tergesa-gesa (membaca) Al-Qur’an sebelum selesai pewahyuannya kepadamu dan katakanlah, “Ya Tuhanku, tambahkanlah ilmu kepadaku.”',
        'sumber' => 'QS. Thaha: 114',
        'catatan' => 'Di kalangan santri lazim menyambungnya seperti doa Nabi Musa di bawah (memohon kelapangan dada dan kemudahan).',
      ),
      2 => 
      array (
        'judul' => 'Doa Sesudah Belajar',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَسْتَوْدِعُكَ مَا عَلَّمْتَنِيهِ، فَارْدُدْهُ إِلَيَّ عِنْدَ حَاجَتِي إِلَيْهِ',
        'latin' => 'Allāhumma innī astawdi‘uka mā ‘allamtanīh, fardudhu ilayya ‘inda ḥājatī ilayh.',
        'arti' => 'Ya Allah, aku menitipkan kepada-Mu ilmu yang telah Engkau ajarkan kepadaku; kembalikanlah ia kepadaku ketika aku membutuhkannya.',
        'sumber' => 'Lafal doa yang masyhur diamalkan (bukan hadits marfu‘)',
        'catatan' => '',
      ),
      3 => 
      array (
        'judul' => 'Doa Mohon Ilmu yang Bermanfaat',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَعُوذُ بِكَ مِنْ عِلْمٍ لَا يَنْفَعُ، وَمِنْ قَلْبٍ لَا يَخْشَعُ، وَمِنْ نَفْسٍ لَا تَشْبَعُ، وَمِنْ دَعْوَةٍ لَا يُسْتَجَابُ لَهَا',
        'latin' => 'Allāhumma innī a‘ūżu bika min ‘ilmin lā yanfa‘, wa min qalbin lā yakhsya‘, wa min nafsin lā tasyba‘, wa min da‘watin lā yustajābu lahā.',
        'arti' => 'Ya Allah, aku berlindung kepada-Mu dari ilmu yang tidak bermanfaat, dari hati yang tidak khusyuk, dari jiwa yang tidak pernah merasa cukup, dan dari doa yang tidak dikabulkan.',
        'sumber' => 'HR. Muslim no. 2722',
        'catatan' => '',
      ),
      4 => 
      array (
        'judul' => 'Doa Agar Tidak Mudah Lupa',
        'arab' => 'اَللّٰهُمَّ ذَكِّرْنِي مِنْهُ مَا نَسِيتُ، وَعَلِّمْنِي مِنْهُ مَا جَهِلْتُ',
        'latin' => 'Allāhumma żakkirnī minhu mā nasīt, wa ‘allimnī minhu mā jahilt.',
        'arti' => 'Ya Allah, ingatkanlah aku pada apa yang aku lupakan darinya, dan ajarkanlah kepadaku apa yang belum aku ketahui darinya.',
        'sumber' => 'Lafal doa yang masyhur diamalkan (bukan hadits marfu‘)',
        'catatan' => 'Diamalkan sebelum menghafal atau mengulang pelajaran (lazim dibaca sebelum membaca Al-Qur’an).',
      ),
      5 => 
      array (
        'judul' => 'Doa Mudah Hafal dan Memahami',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَسْأَلُكَ فَهْمَ النَّبِيِّينَ، وَحِفْظَ الْمُرْسَلِينَ، وَإِلْهَامَ الْمَلَائِكَةِ الْمُقَرَّبِينَ',
        'latin' => 'Allāhumma innī as’aluka fahman-nabiyyīn, wa ḥifẓal-mursalīn, wa ilhāmal-malā’ikatil-muqarrabīn.',
        'arti' => 'Ya Allah, aku memohon kepada-Mu pemahaman para nabi, hafalan para rasul, dan ilham para malaikat yang didekatkan kepada-Mu.',
        'sumber' => 'Lafal doa yang masyhur diamalkan di pesantren (bukan hadits marfu‘)',
        'catatan' => '',
      ),
      6 => 
      array (
        'judul' => 'Doa Menjawab Soal Ujian',
        'arab' => 'قَالَ رَبِّ اشْرَحْ لِيْ صَدْرِيْ ۙ
وَيَسِّرْ لِيْٓ اَمْرِيْ ۙ
وَاحْلُلْ عُقْدَةً مِّنْ لِّسَانِيْ ۙ
يَفْقَهُوْا قَوْلِيْ  ۖ',
        'latin' => 'Qāla rabbisyraḥ lī ṣadrī.
Wa yassir lī amrī.
Waḥlul ‘uqdatam mil lisānī.
Yafqahū qaulī.',
        'arti' => 'Dia (Musa) berkata, “Wahai Tuhanku, lapangkanlah dadaku,
mudahkanlah untukku urusanku,
dan lepaskanlah kekakuan dari lidahku
agar mereka mengerti perkataanku.',
        'sumber' => 'QS. Thaha: 25–28',
        'catatan' => 'Doa Nabi Musa ketika diperintahkan menghadap Firaun; diamalkan sebelum ujian agar dada lapang, urusan mudah, dan lisan lancar menjelaskan.',
      ),
      7 => 
      array (
        'judul' => 'Doa Mendoakan Guru',
        'arab' => 'اَللّٰهُمَّ اغْفِرْ لِي وَلِوَالِدَيَّ وَلِمَنْ عَلَّمَنِي، وَلِجَمِيعِ الْمُؤْمِنِينَ وَالْمُؤْمِنَاتِ',
        'latin' => 'Allāhummagfir lī wa liwālidayya wa liman ‘allamanī, wa lijamī‘il-mu’minīna wal-mu’mināt.',
        'arti' => 'Ya Allah, ampunilah aku, kedua orang tuaku, orang yang telah mengajariku, serta seluruh mukmin laki-laki dan perempuan.',
        'sumber' => 'Lafal doa yang masyhur diamalkan (bukan hadits marfu‘)',
        'catatan' => 'Mendoakan guru termasuk adab menuntut ilmu; guru dan orang tua menempati kedudukan yang mulia.',
      ),
      8 => 
      array (
        'judul' => 'Doa Penutup Majelis',
        'arab' => 'سُبْحَانَكَ اللّٰهُمَّ وَبِحَمْدِكَ، أَشْهَدُ أَنْ لَا إِلٰهَ إِلَّا أَنْتَ، أَسْتَغْفِرُكَ وَأَتُوبُ إِلَيْكَ',
        'latin' => 'Subḥānaka Allāhumma wa biḥamdik, asyhadu an lā ilāha illā anta, astagfiruka wa atūbu ilayk.',
        'arti' => 'Maha Suci Engkau ya Allah, dan segala puji bagi-Mu. Aku bersaksi tiada tuhan selain Engkau. Aku memohon ampunan-Mu dan bertaubat kepada-Mu.',
        'sumber' => 'HR. Abu Dawud no. 4859, Tirmidzi no. 3433',
        'catatan' => 'Dibaca setiap selesai majelis ilmu, pengajian, atau pertemuan; menjadi penebus kekhilafan selama majelis.',
      ),
    ),
  ),
  'doa-waktu-tertentu' => 
  array (
    'judul' => 'Doa Waktu Tertentu',
    'ikon' => 'kalender',
    'keterangan' => 'Doa menurut waktu dan bulan Hijriah: awal dan akhir tahun, Rajab, Nisfu Sya’ban, Ramadhan, hingga malam Idul Fitri dan Idul Adha.',
    'urutan' => 7,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Akhir Tahun',
        'arab' => 'اَللّٰهُمَّ مَا عَمِلْتُ فِي هٰذِهِ السَّنَةِ مِمَّا نَهَيْتَنِي عَنْهُ فَلَمْ أَتُبْ مِنْهُ، وَلَمْ تَرْضَهُ وَلَمْ تَنْسَهُ، وَحَلُمْتَ عَلَيَّ حِينَ قُدْرَتَكَ عَلَى عُقُوبَتِي، وَدَعَوْتَنِي إِلَى التَّوْبَةِ بَعْدَ جُرْأَتِي عَلَيْكَ، فَإِنِّي أَسْتَغْفِرُكَ فَاغْفِرْ لِي، وَمَا عَمِلْتُ فِيهِ مِمَّا تَرْضَاهُ وَوَعَدْتَنِي عَلَيْهِ الثَّوَابَ، فَأَسْأَلُكَ أَنْ تَتَقَبَّلَهُ مِنِّي، وَلَا تَقْطَعَ رَجَائِي فِيكَ يَا كَرِيمُ',
        'latin' => 'Allāhumma mā ‘amiltu fī hāżihis-sanati mimmā nahaitanī ‘anhu falam atub minhu, wa lam tarḍahu wa lam tansahu, wa ḥalumta ‘alayya ḥīna qudratika ‘alā ‘uqūbatī, wa da‘autanī ilat-taubati ba‘da jur’atī ‘alaika, fa innī astagfiruka fagfir lī, wa mā ‘amiltu fīhi mimmā tarḍāhu wa wa‘adtanī ‘alaihiṡ-ṡawāba, fa as’aluka an tataqabbalahū minnī, wa lā taqṭa‘a rajā’ī fīka yā karīm.',
        'arti' => 'Ya Allah, apa yang telah aku kerjakan pada tahun ini dari hal-hal yang Engkau larang, sedangkan aku belum bertaubat darinya, dan Engkau tidak meridainya serta tidak melupakannya, sementara Engkau tetap bersabar atasku padahal Engkau mampu menghukumku, dan Engkau masih menyeruku bertaubat setelah aku berlaku lancang terhadap-Mu — maka sungguh aku memohon ampunan-Mu, ampunilah aku. Dan apa yang telah aku kerjakan pada tahun itu dari hal yang Engkau ridai serta Engkau janjikan pahala atasku, maka aku memohon kepada-Mu agar Engkau menerimanya dariku dan tidak memutus harapanku kepada-Mu, wahai Yang Maha Mulia.',
        'sumber' => 'Doa masyhur dalam kitab-kitab doa (bukan hadits marfu‘)',
        'catatan' => 'Dibaca pada akhir bulan Dzulhijjah, lazimnya menjelang Maghrib pada malam 1 Muharram.',
      ),
      1 => 
      array (
        'judul' => 'Doa Awal Tahun',
        'arab' => 'اَللّٰهُمَّ أَنْتَ الْأَبَدِيُّ الْقَدِيمُ، وَهٰذَا عَامٌ جَدِيدٌ قَدْ أَقْبَلَ، أَسْأَلُكَ الْعِصْمَةَ فِيهِ مِنَ الشَّيْطَانِ وَأَوْلِيَائِهِ، وَالْعَوْنَ عَلَى هٰذِهِ النَّفْسِ الْأَمَّارَةِ بِالسُّوءِ، وَالِاشْتِغَالَ بِمَا يُقَرِّبُنِي إِلَيْكَ زُلْفَى، يَا ذَا الْجَلَالِ وَالْإِكْرَامِ',
        'latin' => 'Allāhumma antal-abadīyul-qadīm, wa hāżā ‘āmun jadīdun qad aqbala, as’alukal-‘iṣmata fīhi minasy-syaiṭāni wa auliyā’ih, wal-‘auna ‘alā hāżihin-nafsil-ammārati bis-sū’, wal-isytigāla bimā yuqarribunī ilaika zulfā, yā żal-jalāli wal-ikrām.',
        'arti' => 'Ya Allah, Engkaulah Yang Maha Abadi lagi Maha Dahulu, dan ini tahun baru telah datang. Aku memohon kepada-Mu penjagaan pada tahun ini dari setan dan para pengikutnya, pertolongan menghadapi hawa nafsu yang selalu menyuruh kepada keburukan, serta kesibukan dengan hal-hal yang mendekatkan diriku kepada-Mu. Wahai Yang Maha Memiliki keagungan dan kemuliaan.',
        'sumber' => 'Doa masyhur dalam kitab-kitab doa (bukan hadits marfu‘)',
        'catatan' => 'Dibaca pada malam 1 Muharram, setelah doa akhir tahun.',
      ),
      2 => 
      array (
        'judul' => 'Doa Bulan Rajab',
        'arab' => 'اَللّٰهُمَّ بَارِكْ لَنَا فِي رَجَبَ وَشَعْبَانَ، وَبَلِّغْنَا رَمَضَانَ',
        'latin' => 'Allāhumma bārik lanā fī Rajaba wa Sya‘bāna, wa ballignā Ramaḍān.',
        'arti' => 'Ya Allah, berkahilah kami pada bulan Rajab dan Sya’ban, dan sampaikanlah kami pada bulan Ramadhan.',
        'sumber' => 'HR. Ahmad & Al-Baihaqi; dinilai hasan sebagian ulama',
        'catatan' => 'Diamalkan sejak masuk bulan Rajab hingga Ramadhan; Rajab termasuk bulan yang dimuliakan (al-asyhur al-ḥurum).',
      ),
      3 => 
      array (
        'judul' => 'Doa Malam 27 Rajab (Isra Mikraj)',
        'arab' => 'سُبْحٰنَ الَّذِيْٓ اَسْرٰى بِعَبْدِهٖ لَيْلًا مِّنَ الْمَسْجِدِ الْحَرَامِ اِلَى الْمَسْجِدِ الْاَقْصَا الَّذِيْ بٰرَكْنَا حَوْلَهٗ لِنُرِيَهٗ مِنْ اٰيٰتِنَاۗ اِنَّهٗ هُوَ السَّمِيْعُ الْبَصِيْرُ',
        'latin' => 'Subḥānal-lażī asrā bi‘abdihī lailam minal-masjidil ḥarāmi ilal-masjidil-aqṣal-lażī bāraknā ḥaulahū linuriyahū min āyātinā, innahū huwas-samī‘ul-baṣīr(u).',
        'arti' => 'Maha Suci (Allah) yang telah memperjalankan hamba-Nya (Nabi Muhammad) pada malam hari dari Masjidilharam ke Masjidilaqsa yang telah Kami berkahi sekelilingnya agar Kami perlihatkan kepadanya sebagian tanda-tanda (kebesaran) Kami. Sesungguhnya Dia Maha Mendengar lagi Maha Melihat.',
        'sumber' => 'QS. Al-Isra: 1',
        'catatan' => 'Dibaca pada malam 27 Rajab untuk mengenang peristiwa Isra Mikraj; diamalkan pula dengan puasa sunnah dan qiyamul lail.',
      ),
      4 => 
      array (
        'judul' => 'Doa Malam Nisfu Sya’ban',
        'arab' => 'اَللّٰهُمَّ إِنْ كُنْتَ كَتَبْتَنِي فِي أُمِّ الْكِتَابِ شَقِيًّا أَوْ مَحْرُومًا أَوْ مُقَتَّرًا عَلَيَّ فِي الرِّزْقِ، فَامْحُ اللّٰهُمَّ فِي أُمِّ الْكِتَابِ شِقَاوَتِي وَحِرْمَانِي وَتَقْتِيرَ رِزْقِي، وَأَثْبِتْنِي عِنْدَكَ سَعِيدًا مَرْزُوقًا لِلْخَيْرَاتِ',
        'latin' => 'Allāhumma in kunta katabtanī fī ummil-kitābi syaqiyyan au maḥrūman au muqattaran ‘alayya fir-rizqi, famḥullāhumma fī ummil-kitābi syiqāwatī wa ḥirmānī wa taqtīra rizqī, wa aṡbitnī ‘indaka sa‘īdan marzūqan lil-khairāt.',
        'arti' => 'Ya Allah, jika Engkau telah menetapkan aku di Ummul Kitab sebagai orang yang sengsara, atau terhalang dari kebaikan, atau sempit rezekinya, maka hapuslah ya Allah di Ummul Kitab kesengsaraanku, keterhalanganku, dan kesempitan rezekiku; dan tetapkanlah aku di sisi-Mu sebagai orang yang berbahagia, diberi rezeki, dan dimudahkan untuk berbagai kebaikan.',
        'sumber' => 'Penggalan doa Nisfu Sya’ban yang masyhur (bukan hadits marfu‘)',
        'catatan' => 'Diamalkan pada malam 15 Sya’ban setelah membaca Yasin; isinya memohon agar takdir yang berat diganti dengan kebaikan.',
      ),
      5 => 
      array (
        'judul' => 'Doa Awal Ramadhan (Melihat Hilal)',
        'arab' => 'اَللّٰهُمَّ أَهِلَّهُ عَلَيْنَا بِالْأَمْنِ وَالْإِيمَانِ، وَالسَّلَامَةِ وَالْإِسْلَامِ، رَبِّي وَرَبُّكَ اللّٰهُ',
        'latin' => 'Allāhumma ahillahū ‘alainā bil-amni wal-īmāni, was-salāmati wal-islāmi, rabbī wa rabbukallāh.',
        'arti' => 'Ya Allah, terbitkanlah bulan ini atas kami dengan keamanan dan keimanan, keselamatan dan keislaman. Tuhanku dan Tuhanmu adalah Allah.',
        'sumber' => 'HR. Tirmidzi no. 3451',
        'catatan' => 'Dibaca saat melihat hilal awal Ramadhan; berlaku pula untuk hilal Syawal dan Dzulhijjah.',
      ),
      6 => 
      array (
        'judul' => 'Takbir Malam Idul Fitri dan Idul Adha',
        'arab' => 'اَللّٰهُ أَكْبَرُ، اَللّٰهُ أَكْبَرُ، اَللّٰهُ أَكْبَرُ، لَا إِلٰهَ إِلَّا اللّٰهُ وَاللّٰهُ أَكْبَرُ، اَللّٰهُ أَكْبَرُ وَلِلّٰهِ الْحَمْدُ',
        'latin' => 'Allāhu akbar, Allāhu akbar, Allāhu akbar. Lā ilāha illallāhu wallāhu akbar. Allāhu akbar wa lillāhil-ḥamd.',
        'arti' => 'Allah Maha Besar, Allah Maha Besar, Allah Maha Besar. Tiada tuhan selain Allah, dan Allah Maha Besar. Allah Maha Besar dan segala puji bagi Allah.',
        'sumber' => 'Takbir mursal yang disunnahkan (lihat QS. Al-Baqarah: 185 & 203)',
        'catatan' => 'Dikumandangkan sejak malam Idul Fitri sampai khatib memulai khutbah, dan sejak malam Idul Adha sampai hari Tasyrik.',
      ),
    ),
  ),
  'doa-kualitas-diri' => 
  array (
    'judul' => 'Doa Kualitas Diri',
    'ikon' => 'tunjuk',
    'keterangan' => 'Doa memperbaiki diri: dijauhkan dari maksiat, giat beribadah, akhlak mulia, istiqamah, hingga husnul khotimah.',
    'urutan' => 8,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Dijauhkan dari Maksiat',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَعُوذُ بِكَ مِنْ مُنْكَرَاتِ الْأَخْلَاقِ وَالْأَعْمَالِ وَالْأَهْوَاءِ وَالْأَدْوَاءِ',
        'latin' => 'Allāhumma innī a‘ūżu bika min munkarātil-akhlāqi wal-a‘māli wal-ahwā’i wal-adwā’.',
        'arti' => 'Ya Allah, aku berlindung kepada-Mu dari akhlak, perbuatan, hawa nafsu, dan penyakit-penyakit yang tercela.',
        'sumber' => 'HR. Tirmidzi no. 3591',
        'catatan' => '',
      ),
      1 => 
      array (
        'judul' => 'Doa Agar Giat Beribadah',
        'arab' => 'اَللّٰهُمَّ أَعِنِّي عَلَى ذِكْرِكَ وَشُكْرِكَ وَحُسْنِ عِبَادَتِكَ',
        'latin' => 'Allāhumma a‘innī ‘alā żikrika wa syukrika wa ḥusni ‘ibādatik.',
        'arti' => 'Ya Allah, tolonglah aku untuk selalu mengingat-Mu, bersyukur kepada-Mu, dan beribadah dengan sebaik-baiknya.',
        'sumber' => 'HR. Abu Dawud no. 1522, Nasa’i',
        'catatan' => 'Doa yang diajarkan Rasulullah kepada Mu‘adz bin Jabal; dibaca setiap selesai shalat.',
      ),
      2 => 
      array (
        'judul' => 'Doa Mohon Akhlak Mulia',
        'arab' => 'اَللّٰهُمَّ اهْدِنِي لِأَحْسَنِ الْأَخْلَاقِ، فَإِنَّهُ لَا يَهْدِي لِأَحْسَنِهَا إِلَّا أَنْتَ، وَاصْرِفْ عَنِّي سَيِّئَهَا، فَإِنَّهُ لَا يَصْرِفُ عَنِّي سَيِّئَهَا إِلَّا أَنْتَ',
        'latin' => 'Allāhummahdinī li’aḥsanil-akhlāq, fa innahū lā yahdī li’aḥsanihā illā anta, waṣrif ‘annī sayyi’ahā, fa innahū lā yaṣrifu ‘annī sayyi’ahā illā ant.',
        'arti' => 'Ya Allah, tunjukilah aku kepada akhlak yang terbaik, sebab tiada yang dapat menunjuki kepada yang terbaik itu selain Engkau. Dan jauhkanlah dariku akhlak yang buruk, sebab tiada yang dapat menjauhkannya dariku selain Engkau.',
        'sumber' => 'HR. Muslim no. 771 (dari Ali bin Abi Thalib)',
        'catatan' => 'Bagian dari doa malam yang dibaca Rasulullah dalam shalat tahajud.',
      ),
      3 => 
      array (
        'judul' => 'Doa Menghilangkan Rasa Malas',
        'arab' => 'اَللّٰهُمَّ إِنِّي أَعُوذُ بِكَ مِنَ الْعَجْزِ وَالْكَسَلِ',
        'latin' => 'Allāhumma innī a‘ūżu bika minal-‘ajzi wal-kasal.',
        'arti' => 'Ya Allah, aku berlindung kepada-Mu dari kelemahan dan kemalasan.',
        'sumber' => 'HR. Bukhari no. 6369, Muslim no. 2706',
        'catatan' => 'Penggalan dari doa perlindungan yang dibaca Rasulullah pada pagi dan petang; dapat dilengkapi “wal-jubni wal-bukhli wal-haram”.',
      ),
      4 => 
      array (
        'judul' => 'Doa Meredam Rasa Marah',
        'arab' => 'أَعُوذُ بِاللّٰهِ مِنَ الشَّيْطَانِ الرَّجِيمِ',
        'latin' => 'A‘ūżu billāhi minasy-syaiṭānir-rajīm.',
        'arti' => 'Aku berlindung kepada Allah dari setan yang terkutuk.',
        'sumber' => 'HR. Bukhari no. 3282, Muslim no. 2610',
        'catatan' => 'Rasulullah bersabda bahwa marah berasal dari setan, dan setan diciptakan dari api; maka redakanlah dengan membaca ta‘awudz, mengubah posisi, dan berwudhu.',
      ),
      5 => 
      array (
        'judul' => 'Doa Mohon Istiqamah',
        'arab' => 'يَا مُقَلِّبَ الْقُلُوبِ، ثَبِّتْ قَلْبِي عَلَى دِينِكَ',
        'latin' => 'Yā muqallibal-qulūb, ṡabbit qalbī ‘alā dīnik.',
        'arti' => 'Wahai Yang Membolak-balikkan hati, tetapkanlah hatiku pada agama-Mu.',
        'sumber' => 'HR. Tirmidzi no. 2140, Ahmad',
        'catatan' => 'Doa yang paling sering dibaca Rasulullah; diamalkan ketika iman terasa naik turun.',
      ),
      6 => 
      array (
        'judul' => 'Doa Mohon Umur Berkah',
        'arab' => 'اَللّٰهُمَّ اجْعَلْ خَيْرَ عُمْرِي آخِرَهُ، وَخَيْرَ عَمَلِي خَوَاتِمَهُ، وَخَيْرَ أَيَّامِي يَوْمَ أَلْقَاكَ',
        'latin' => 'Allāhummaj‘al khaira ‘umrī ākhirah, wa khaira ‘amalī khawātimah, wa khaira ayyāmī yauma alqāk.',
        'arti' => 'Ya Allah, jadikanlah sebaik-baik umurku pada akhirnya, sebaik-baik amalku pada penutupnya, dan sebaik-baik hariku pada hari aku berjumpa dengan-Mu.',
        'sumber' => 'Doa masyhur dari Abu Bakar ash-Shiddiq (dinukil dalam kitab-kitab doa)',
        'catatan' => '',
      ),
      7 => 
      array (
        'judul' => 'Doa Mohon Husnul Khotimah',
        'arab' => 'رَبَّنَآ اِنَّنَا سَمِعْنَا مُنَادِيًا يُّنَادِيْ لِلْاِيْمَانِ اَنْ اٰمِنُوْا بِرَبِّكُمْ فَاٰمَنَّا ۖرَبَّنَا فَاغْفِرْ لَنَا ذُنُوْبَنَا وَكَفِّرْ عَنَّا سَيِّاٰتِنَا وَتَوَفَّنَا مَعَ الْاَبْرَارِۚ',
        'latin' => 'Rabbanā innanā sami‘nā munādiyay yunādī lil-īmāni an āminū birabbikum fa āmannā, rabbanā fagfir lanā żunūbanā wa kaffir ‘annā sayyi\'ātinā wa tawaffanā ma‘al-abrār(i).',
        'arti' => 'Ya Tuhan kami, sesungguhnya kami mendengar orang yang menyeru pada keimanan, yaitu ‘Berimanlah kamu kepada Tuhanmu,’ maka kami pun beriman. Ya Tuhan kami, ampunilah dosa-dosa kami, hapuskanlah kesalahan-kesalahan kami, dan wafatkanlah kami beserta orang-orang yang selalu berbuat kebaikan.',
        'sumber' => 'QS. Ali Imran: 193',
        'catatan' => 'Doa para ulul albab agar diwafatkan bersama orang-orang yang baik (husnul khotimah).',
      ),
    ),
  ),
  'doa-pernikahan' => 
  array (
    'judul' => 'Doa Pernikahan & Rumah Tangga',
    'ikon' => 'rumah',
    'keterangan' => 'Doa mendekatkan jodoh, khutbah lamaran dan nikah, mendoakan pengantin baru, hingga menempati rumah baru.',
    'urutan' => 9,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Mendekatkan Jodoh',
        'arab' => 'وَالَّذِيْنَ يَقُوْلُوْنَ رَبَّنَا هَبْ لَنَا مِنْ اَزْوَاجِنَا وَذُرِّيّٰتِنَا قُرَّةَ اَعْيُنٍ وَّاجْعَلْنَا لِلْمُتَّقِيْنَ اِمَامًا',
        'latin' => 'Wal-lażīna yaqūlūna rabbanā hab lanā min azwājinā wa żurriyyātinā qurrata a‘yuniw waj‘alnā lil-muttaqīna imāmā(n).',
        'arti' => 'Dan, orang-orang yang berkata, “Wahai Tuhan kami, anugerahkanlah kepada kami penyejuk mata dari pasangan dan keturunan kami serta jadikanlah kami sebagai pemimpin bagi orang-orang yang bertakwa.”',
        'sumber' => 'QS. Al-Furqan: 74',
        'catatan' => 'Doa para hamba pilihan Allah agar dikaruniai pasangan dan keturunan yang menyejukkan hati.',
      ),
      1 => 
      array (
        'judul' => 'Khutbah Lamaran',
        'arab' => 'إِنَّ الْحَمْدَ لِلّٰهِ نَحْمَدُهُ وَنَسْتَعِينُهُ وَنَسْتَغْفِرُهُ، وَنَعُوذُ بِاللّٰهِ مِنْ شُرُورِ أَنْفُسِنَا وَمِنْ سَيِّئَاتِ أَعْمَالِنَا، مَنْ يَهْدِهِ اللّٰهُ فَلَا مُضِلَّ لَهُ، وَمَنْ يُضْلِلْ فَلَا هَادِيَ لَهُ، وَأَشْهَدُ أَنْ لَا إِلٰهَ إِلَّا اللّٰهُ، وَأَشْهَدُ أَنَّ مُحَمَّدًا رَسُولُ اللّٰهِ',
        'latin' => 'Innal-ḥamda lillāhi naḥmaduhū wa nasta‘īnuhū wa nastagfiruh, wa na‘ūżu billāhi min syurūri anfusinā wa min sayyi’āti a‘mālinā, man yahdihillāhu falā muḍilla lah, wa man yuḍlil falā hādiya lah, wa asyhadu an lā ilāha illallāh, wa asyhadu anna Muḥammadan rasūlullāh.',
        'arti' => 'Sesungguhnya segala puji bagi Allah, kami memuji-Nya, memohon pertolongan-Nya, dan memohon ampunan-Nya. Kami berlindung kepada Allah dari keburukan diri kami dan dari buruknya amal-amal kami. Barang siapa diberi petunjuk oleh Allah, tiada yang dapat menyesatkannya; dan barang siapa disesatkan-Nya, tiada yang dapat memberinya petunjuk. Aku bersaksi bahwa tiada tuhan selain Allah, dan aku bersaksi bahwa Muhammad adalah Rasulullah.',
        'sumber' => 'HR. Abu Dawud no. 2118, Tirmidzi no. 1105',
        'catatan' => 'Inilah “khutbatul hajah” yang dibaca saat melamar, saat akad nikah, dan pada pembuka khutbah lainnya.',
      ),
      2 => 
      array (
        'judul' => 'Khutbah Nikah',
        'arab' => 'إِنَّ الْحَمْدَ لِلّٰهِ نَحْمَدُهُ وَنَسْتَعِينُهُ وَنَسْتَغْفِرُهُ، وَنَعُوذُ بِاللّٰهِ مِنْ شُرُورِ أَنْفُسِنَا وَمِنْ سَيِّئَاتِ أَعْمَالِنَا، مَنْ يَهْدِهِ اللّٰهُ فَلَا مُضِلَّ لَهُ، وَمَنْ يُضْلِلْ فَلَا هَادِيَ لَهُ، وَأَشْهَدُ أَنْ لَا إِلٰهَ إِلَّا اللّٰهُ، وَأَشْهَدُ أَنَّ مُحَمَّدًا رَسُولُ اللّٰهِ. أَمَّا بَعْدُ:
يٰٓاَيُّهَا الَّذِيْنَ اٰمَنُوا اتَّقُوا اللّٰهَ حَقَّ تُقٰىتِهٖ وَلَا تَمُوْتُنَّ اِلَّا وَاَنْتُمْ مُّسْلِمُوْنَ
يٰٓاَيُّهَا النَّاسُ اتَّقُوْا رَبَّكُمُ الَّذِيْ خَلَقَكُمْ مِّنْ نَّفْسٍ وَّاحِدَةٍ وَّخَلَقَ مِنْهَا زَوْجَهَا وَبَثَّ مِنْهُمَا رِجَالًا كَثِيْرًا وَّنِسَاۤءً ۚ وَاتَّقُوا اللّٰهَ الَّذِيْ تَسَاۤءَلُوْنَ بِهٖ وَالْاَرْحَامَ ۗ اِنَّ اللّٰهَ كَانَ عَلَيْكُمْ رَقِيْبًا
يٰٓاَيُّهَا الَّذِيْنَ اٰمَنُوا اتَّقُوا اللّٰهَ وَقُوْلُوْا قَوْلًا سَدِيْدًاۙ
يُّصْلِحْ لَكُمْ اَعْمَالَكُمْ وَيَغْفِرْ لَكُمْ ذُنُوْبَكُمْۗ وَمَنْ يُّطِعِ اللّٰهَ وَرَسُوْلَهٗ فَقَدْ فَازَ فَوْزًا عَظِيْمًا',
        'latin' => 'Innal-ḥamda lillāhi naḥmaduhū wa nasta‘īnuhū wa nastagfiruh, wa na‘ūżu billāhi min syurūri anfusinā wa min sayyi’āti a‘mālinā, man yahdihillāhu falā muḍilla lah, wa man yuḍlil falā hādiya lah, wa asyhadu an lā ilāha illallāh, wa asyhadu anna Muḥammadan rasūlullāh. Ammā ba‘du:
Yā ayyuhal-lażīna āmanuttaqullāha ḥaqqa tuqātihī wa lā tamūtunna illā wa antum muslimūn(a).
Yā ayyuhan-nāsuttaqū rabbakumul-lażī khalaqakum min nafsiw wāḥidatiw wa khalaqa minhā zaujahā wa baṡṡa minhumā rijālan kaṡīraw wa nisā\'ā(n), wattaqullāhal-lażī tasā\'alūna bihī wal-arḥām(a), innallāha kāna ‘alaikum raqībā(n).
Yā ayyuhal-lażīna āmanuttaqullāha wa qūlū qaulan sadīdā(n).
Yuṣliḥ lakum a‘mālakum wa yagfir lakum żunūbakum, wa may yuṭi‘illāha wa rasūlahū faqad fāza fauzan ‘aẓīmā(n).',
        'arti' => 'Sesungguhnya segala puji bagi Allah, kami memuji-Nya, memohon pertolongan-Nya, dan memohon ampunan-Nya. Kami berlindung kepada Allah dari keburukan diri kami dan dari buruknya amal-amal kami. Barang siapa diberi petunjuk oleh Allah, tiada yang dapat menyesatkannya; dan barang siapa disesatkan-Nya, tiada yang dapat memberinya petunjuk. Aku bersaksi bahwa tiada tuhan selain Allah, dan aku bersaksi bahwa Muhammad adalah Rasulullah. Adapun setelah itu:
Wahai orang-orang yang beriman, bertakwalah kepada Allah dengan sebenar-benar takwa kepada-Nya dan janganlah kamu mati kecuali dalam keadaan muslim.
Wahai manusia, bertakwalah kepada Tuhanmu yang telah menciptakanmu dari diri yang satu (Adam) dan Dia menciptakan darinya pasangannya (Hawa). Dari keduanya Allah memperkembangbiakkan laki-laki dan perempuan yang banyak. Bertakwalah kepada Allah yang dengan nama-Nya kamu saling meminta dan (peliharalah) hubungan kekeluargaan. Sesungguhnya Allah selalu menjaga dan mengawasimu.
Wahai orang-orang yang beriman, bertakwalah kamu kepada Allah dan ucapkanlah perkataan yang benar.
Niscaya Dia (Allah) akan memperbaiki amal-amalmu dan mengampuni dosa-dosamu. Siapa yang menaati Allah dan Rasul-Nya, sungguh, dia menang dengan kemenangan yang besar.',
        'sumber' => 'HR. Abu Dawud no. 2118; QS. Ali Imran: 102, An-Nisa: 1, Al-Ahzab: 70–71',
        'catatan' => 'Susunan khutbah nikah: khutbatul hajah, wasiat takwa dengan QS. Ali Imran 102, QS. An-Nisa 1, lalu QS. Al-Ahzab 70–71, kemudian doa untuk kedua mempelai.',
      ),
      3 => 
      array (
        'judul' => 'Doa Mendoakan Pengantin Baru',
        'arab' => 'بَارَكَ اللّٰهُ لَكَ، وَبَارَكَ عَلَيْكَ، وَجَمَعَ بَيْنَكُمَا فِي خَيْرٍ',
        'latin' => 'Bārakallāhu laka, wa bāraka ‘alaika, wa jama‘a bainakumā fī khair.',
        'arti' => 'Semoga Allah memberkahimu, melimpahkan berkah atasmu, dan menghimpun kalian berdua dalam kebaikan.',
        'sumber' => 'HR. Abu Dawud no. 2130, Tirmidzi no. 1091',
        'catatan' => 'Diucapkan kepada pengantin baru; inilah doa yang diajarkan Rasulullah, bukan ucapan “selamat berbahagia” saja.',
      ),
      4 => 
      array (
        'judul' => 'Doa Mohon Rumah Tangga Berkah',
        'arab' => 'اَللّٰهُمَّ أَلِّفْ بَيْنَ قُلُوبِنَا، وَأَصْلِحْ ذَاتَ بَيْنِنَا، وَاهْدِنَا سُبُلَ السَّلَامِ، وَنَجِّنَا مِنَ الظُّلُمَاتِ إِلَى النُّورِ',
        'latin' => 'Allāhumma allif baina qulūbinā, wa aṣliḥ żāta baininā, wahdinā subulas-salām, wa najjinā minaẓ-ẓulumāti ilan-nūr.',
        'arti' => 'Ya Allah, satukanlah hati-hati kami, perbaikilah hubungan di antara kami, tunjukilah kami jalan-jalan keselamatan, dan selamatkanlah kami dari kegelapan menuju cahaya.',
        'sumber' => 'Doa Nabi saw. yang dinukil Imam Nawawi dalam Al-Adzkar',
        'catatan' => '',
      ),
      5 => 
      array (
        'judul' => 'Doa Mohon Dikaruniai Keturunan Saleh',
        'arab' => 'هُنَالِكَ دَعَا زَكَرِيَّا رَبَّهٗ ۚ قَالَ رَبِّ هَبْ لِيْ مِنْ لَّدُنْكَ ذُرِّيَّةً طَيِّبَةً ۚ اِنَّكَ سَمِيْعُ الدُّعَاۤءِ',
        'latin' => 'Hunālika da‘ā zakariyyā rabbahū qāla rabbi hab lī mil ladunka żurriyyatan ṭayyibah(tan), innaka samī‘ud-du‘ā\'(i).',
        'arti' => 'Di sanalah Zakaria berdoa kepada Tuhannya. Dia berkata, “Wahai Tuhanku, karuniakanlah kepadaku keturunan yang baik dari sisi-Mu. Sesungguhnya Engkau Maha Mendengar doa.”',
        'sumber' => 'QS. Ali Imran: 38',
        'catatan' => 'Doa Nabi Zakariya; dibaca suami istri agar dikaruniai anak yang baik agama dan akhlaknya.',
      ),
      6 => 
      array (
        'judul' => 'Doa Menempati Rumah Baru',
        'arab' => 'وَقُلْ رَّبِّ اَنْزِلْنِيْ مُنْزَلًا مُّبٰرَكًا وَّاَنْتَ خَيْرُ الْمُنْزِلِيْنَ',
        'latin' => 'Wa qur rabbi anzilnī munzalam mubārakaw wa anta khairul-munzilīn(a).',
        'arti' => 'Berdoalah, ‘Wahai Tuhanku, tempatkanlah aku pada tempat yang diberkahi dan Engkau adalah sebaik-baik pemberi tempat.’”',
        'sumber' => 'QS. Al-Mu’minun: 29',
        'catatan' => 'Dibaca saat memasuki rumah baru, disertai syukuran dan doa agar rumah menjadi tempat yang diberkahi.',
      ),
    ),
  ),
  'doa-hamil-persalinan' => 
  array (
    'judul' => 'Doa Hamil & Persalinan',
    'ikon' => 'orang',
    'keterangan' => 'Doa memohon keturunan, menjaga janin sejak dalam kandungan, hingga saat persalinan dan bayi baru lahir.',
    'urutan' => 10,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Mohon Keturunan',
        'arab' => 'وَزَكَرِيَّآ اِذْ نَادٰى رَبَّهٗ رَبِّ لَا تَذَرْنِيْ فَرْدًا وَّاَنْتَ خَيْرُ الْوٰرِثِيْنَ ۚ',
        'latin' => 'Wa zakariyyā iż nādā rabbahū rabbi lā tażarnī fardaw wa anta khairul-wāriṡīn(a).',
        'arti' => '(Ingatlah) Zakaria ketika dia berdoa kepada Tuhannya, “Ya Tuhanku, janganlah Engkau biarkan aku hidup seorang diri (tanpa keturunan), sedang Engkau adalah sebaik-baik waris.',
        'sumber' => 'QS. Al-Anbiya: 89',
        'catatan' => 'Doa Nabi Zakariya ketika mendambakan keturunan; dibaca dengan penuh harap oleh pasangan yang belum dikaruniai anak.',
      ),
      1 => 
      array (
        'judul' => 'Doa Selama Bayi dalam Kandungan',
        'arab' => 'اِذْ قَالَتِ امْرَاَتُ عِمْرٰنَ رَبِّ اِنِّيْ نَذَرْتُ لَكَ مَا فِيْ بَطْنِيْ مُحَرَّرًا فَتَقَبَّلْ مِنِّيْ ۚ اِنَّكَ اَنْتَ السَّمِيْعُ الْعَلِيْمُ',
        'latin' => 'Iż qālatimra\'atu ‘imrāna rabbi innī nażartu laka mā fī baṭnī muḥarraran fataqabbal minnī, innaka antas-samī‘ul-‘alīm(u).',
        'arti' => '(Ingatlah) ketika istri Imran berkata, “Wahai Tuhanku, sesungguhnya aku menazarkan kepada-Mu apa yang ada di dalam kandunganku murni untuk-Mu (berkhidmat di Baitulmaqdis). Maka, terimalah (nazar itu) dariku. Sesungguhnya Engkaulah Yang Maha Mendengar lagi Maha Mengetahui.”',
        'sumber' => 'QS. Ali Imran: 35',
        'catatan' => 'Doa Sayyidah Hannah yang menyerahkan bayi dalam kandungannya untuk berkhidmat kepada Allah.',
      ),
      2 => 
      array (
        'judul' => 'Doa Usia Kandungan 4 Bulan',
        'arab' => 'ثُمَّ سَوّٰىهُ وَنَفَخَ فِيْهِ مِنْ رُّوْحِهٖ وَجَعَلَ لَكُمُ السَّمْعَ وَالْاَبْصَارَ وَالْاَفْـِٕدَةَۗ قَلِيْلًا مَّا تَشْكُرُوْنَ',
        'latin' => 'Ṡumma sawwāhu wa nafakha fīhi mir rūḥihī wa ja‘ala lakumus-sam‘a wal-abṣāra wal-af\'idah(ta), qalīlam mā tasykurūn(a).',
        'arti' => 'Kemudian, Dia menyempurnakannya dan meniupkan roh (ciptaan)-Nya ke dalam (tubuh)-nya. Dia menjadikan pendengaran, penglihatan, dan hati nurani untukmu. Sedikit sekali kamu bersyukur.',
        'sumber' => 'QS. As-Sajdah: 9',
        'catatan' => 'Pada usia sekitar 4 bulan (120 hari) ruh ditiupkan. Dibaca sebagai tadarus dan doa agar janin dianugerahi kesempurnaan fisik, akal, dan hati; lazim disertai sedekah dan doa bersama keluarga.',
      ),
      3 => 
      array (
        'judul' => 'Doa Usia Kandungan 7 Bulan',
        'arab' => 'وَوَصَّيْنَا الْاِنْسَانَ بِوَالِدَيْهِ اِحْسَانًا ۗحَمَلَتْهُ اُمُّهٗ كُرْهًا وَّوَضَعَتْهُ كُرْهًا ۗوَحَمْلُهٗ وَفِصٰلُهٗ ثَلٰثُوْنَ شَهْرًا ۗحَتّٰىٓ اِذَا بَلَغَ اَشُدَّهٗ وَبَلَغَ اَرْبَعِيْنَ سَنَةًۙ  قَالَ رَبِّ اَوْزِعْنِيْٓ اَنْ اَشْكُرَ نِعْمَتَكَ الَّتِيْٓ اَنْعَمْتَ عَلَيَّ وَعَلٰى وَالِدَيَّ وَاَنْ اَعْمَلَ صَالِحًا تَرْضٰىهُ وَاَصْلِحْ لِيْ فِيْ ذُرِّيَّتِيْۗ اِنِّيْ تُبْتُ اِلَيْكَ وَاِنِّيْ مِنَ الْمُسْلِمِيْنَ',
        'latin' => 'Wa waṣṣainal-insāna biwālidaihi iḥsānā(n), ḥamalathu ummuhū kurhaw wa waḍa‘athu kurhā(n), wa ḥamluhū wa fiṣāluhū ṡalāṡūna syahrā(n), ḥattā iżā balaga asyuddahū wa balaga arba‘īna sanah(tan), qāla rabbi auzi‘nī an asykura ni‘matakal-latī an‘amta ‘alayya wa ‘alā wālidayya wa an a‘mala ṣāliḥan tarḍāhu wa aṣliḥ lī fī żurriyyatī, innī tubtu ilaika wa innī minal-muslimīn(a).',
        'arti' => 'Kami wasiatkan kepada manusia agar berbuat baik kepada kedua orang tuanya. Ibunya telah mengandungnya dengan susah payah dan melahirkannya dengan susah payah (pula). Mengandung sampai menyapihnya itu selama tiga puluh bulan. Sehingga, apabila telah dewasa dan umurnya mencapai empat puluh tahun, dia (anak itu) berkata, “Wahai Tuhanku, berilah petunjuk agar aku dapat mensyukuri nikmat-Mu yang telah Engkau anugerahkan kepadaku dan kepada kedua orang tuaku, dapat beramal saleh yang Engkau ridai, dan berikanlah kesalehan kepadaku hingga kepada anak cucuku. Sesungguhnya aku bertobat kepada-Mu dan sesungguhnya aku termasuk orang-orang muslim.”',
        'sumber' => 'QS. Al-Ahqaf: 15',
        'catatan' => 'Ayat tentang keberatan seorang ibu mengandung dan menyusui, serta doa agar anak menjadi hamba yang bersyukur dan saleh. Diamalkan pada usia kehamilan 7 bulan.',
      ),
      4 => 
      array (
        'judul' => 'Doa Saat Persalinan',
        'arab' => 'اَللّٰهُمَّ يَسِّرْ وِلَادَتِي، وَاحْفَظْ وَلَدِي، وَعَافِنِي وَعَافِهِ',
        'latin' => 'Allāhumma yassir wilādatī, waḥfaẓ waladī, wa ‘āfinī wa ‘āfih.',
        'arti' => 'Ya Allah, mudahkanlah persalinanku, jagalah anakku, dan berilah kesehatan kepadaku serta kepadanya.',
        'sumber' => 'Lafal doa yang lazim diamalkan (bukan hadits marfu‘)',
        'catatan' => 'Dianjurkan pula memperbanyak membaca QS. Al-Fatihah, Ayat Kursi, dan tiga surah mu‘awwidzat selama proses persalinan.',
      ),
      5 => 
      array (
        'judul' => 'Doa Saat Bayi Baru Lahir',
        'arab' => 'أُعِيذُكَ بِكَلِمَاتِ اللّٰهِ التَّامَّةِ مِنْ كُلِّ شَيْطَانٍ وَهَامَّةٍ، وَمِنْ كُلِّ عَيْنٍ لَامَّةٍ',
        'latin' => 'U‘īżuka bikalimātillāhit-tāmmati min kulli syaiṭānin wa hāmmah, wa min kulli ‘ainin lāmmah.',
        'arti' => 'Aku memohon perlindungan untukmu dengan kalimat-kalimat Allah yang sempurna dari segala setan, hewan berbisa, dan dari setiap mata yang menimpakan keburukan.',
        'sumber' => 'HR. Bukhari no. 3371',
        'catatan' => 'Doa yang dibaca Nabi Ibrahim untuk Ismail dan Ishak. Untuk bayi perempuan, lafaznya menjadi “U‘īżukā …”. Disunnahkan pula mengadzani telinga kanan dan mentahnik bayi.',
      ),
      6 => 
      array (
        'judul' => 'Doa Agar Diberi Anak Laki-laki',
        'arab' => 'رَبِّ هَبْ لِيْ مِنَ الصّٰلِحِيْنَ',
        'latin' => 'Rabbi hab lī minaṣ-ṣāliḥīn(a).',
        'arti' => '100. (Ibrahim berdoa,) “Ya Tuhanku, anugerahkanlah kepadaku (keturunan) yang termasuk orang-orang saleh.”',
        'sumber' => 'QS. Ash-Shaffat: 100',
        'catatan' => 'Doa Nabi Ibrahim yang dikaruniai seorang anak yang sabar (Ismail). Untuk permohonan anak perempuan, doa yang diajarkan tetap sama: memohon keturunan yang saleh sebagaimana QS. Ali Imran 38.',
      ),
    ),
  ),
  'doa-para-nabi' => 
  array (
    'judul' => 'Doa Para Nabi di Al-Qur’an',
    'ikon' => 'kitab',
    'keterangan' => 'Doa-doa para nabi yang termaktub dalam Al-Qur’an, lengkap dengan teks Arab, tulisan latin, dan terjemahan Kemenag.',
    'urutan' => 11,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Nabi Adam',
        'arab' => 'قَالَا رَبَّنَا ظَلَمْنَآ اَنْفُسَنَا وَاِنْ لَّمْ تَغْفِرْ لَنَا وَتَرْحَمْنَا لَنَكُوْنَنَّ مِنَ الْخٰسِرِيْنَ',
        'latin' => 'Qālā rabbanā ẓalamnā anfusanā wa illam tagfir lanā wa tarḥamnā lanakūnanna minal-khāsirīn(a).',
        'arti' => 'Keduanya berkata, “Ya Tuhan kami, kami telah menzalimi diri kami sendiri. Jika Engkau tidak mengampuni kami dan tidak merahmati kami, niscaya kami termasuk orang-orang yang rugi.”',
        'sumber' => 'QS. Al-A’raf: 23',
        'catatan' => 'Doa taubat Nabi Adam dan Hawa setelah memakan buah terlarang.',
      ),
      1 => 
      array (
        'judul' => 'Doa Nabi Nuh',
        'arab' => 'رَبِّ اغْفِرْ لِيْ وَلِوَالِدَيَّ وَلِمَنْ دَخَلَ بَيْتِيَ مُؤْمِنًا وَّلِلْمُؤْمِنِيْنَ وَالْمُؤْمِنٰتِۗ وَلَا تَزِدِ الظّٰلِمِيْنَ اِلَّا تَبَارًا ࣖ',
        'latin' => 'Rabbigfir lī wa liwālidayya wa liman dakhala baitiya  mu\'minaw wa lil-mu\'minīna wal-mu\'mināt(i), wa lā tazidiẓ-ẓālimīna illā tabārā(n).',
        'arti' => 'Ya Tuhanku, ampunilah aku, ibu bapakku, dan siapa pun yang memasuki rumahku dengan beriman dan semua orang yang beriman laki-laki dan perempuan. Janganlah Engkau tambahkan bagi orang-orang zalim itu selain kehancuran.”',
        'sumber' => 'QS. Nuh: 28',
        'catatan' => 'Doa Nabi Nuh untuk dirinya, kedua orang tuanya, dan kaum mukmin yang masuk ke rumahnya.',
      ),
      2 => 
      array (
        'judul' => 'Doa Nabi Ibrahim dan Nabi Ismail',
        'arab' => 'وَاِذْ يَرْفَعُ اِبْرٰهٖمُ الْقَوَاعِدَ مِنَ الْبَيْتِ وَاِسْمٰعِيْلُۗ رَبَّنَا تَقَبَّلْ مِنَّا ۗ اِنَّكَ اَنْتَ السَّمِيْعُ الْعَلِيْمُ',
        'latin' => 'Wa iż yarfa‘u ibrāhīmul-qawā‘ida minal-baiti wa ismā‘īl(u), rabbanā taqabbal minnā, innaka antas-samī‘ul-‘alīm(u).',
        'arti' => '(Ingatlah) ketika Ibrahim meninggikan fondasi Baitullah bersama Ismail (seraya berdoa), “Ya Tuhan kami, terimalah (amal) dari kami. Sesungguhnya Engkaulah Yang Maha Mendengar lagi Maha Mengetahui.',
        'sumber' => 'QS. Al-Baqarah: 127',
        'catatan' => 'Doa keduanya ketika meninggikan fondasi Ka‘bah.',
      ),
      3 => 
      array (
        'judul' => 'Doa Nabi Ibrahim',
        'arab' => 'رَبِّ هَبْ لِيْ حُكْمًا وَّاَلْحِقْنِيْ بِالصّٰلِحِيْنَ ۙ
وَاجْعَلْ لِّيْ لِسَانَ صِدْقٍ فِى الْاٰخِرِيْنَ ۙ
وَاجْعَلْنِيْ مِنْ وَّرَثَةِ جَنَّةِ النَّعِيْمِ ۙ',
        'latin' => 'Rabbi hab lī ḥukmaw wa alḥiqnī biṣ-ṣāliḥīn(a).
Waj‘al lī lisāna ṣidqin fil-ākhirīn(a).
Waj‘alnī miw waraṡati janatin na‘īm(i).',
        'arti' => '(Ibrahim berdoa,) “Wahai Tuhanku, berikanlah kepadaku hukum (ilmu dan hikmah) dan pertemukanlah aku dengan orang-orang saleh.
Jadikanlah aku sebagai buah tutur yang baik di kalangan orang-orang (yang datang) kemudian.
Jadikanlah aku termasuk orang yang mewarisi surga yang penuh kenikmatan.',
        'sumber' => 'QS. Asy-Syu’ara: 83–85',
        'catatan' => 'Doa Nabi Ibrahim memohon hikmah, bergabung dengan orang saleh, reputasi baik, dan tempat di surga.',
      ),
      4 => 
      array (
        'judul' => 'Doa Nabi Luth',
        'arab' => 'رَبِّ نَجِّنِيْ وَاَهْلِيْ مِمَّا يَعْمَلُوْنَ',
        'latin' => 'Rabbi najjinī wa ahlī mimmā ya‘malūn(a).',
        'arti' => '(Lut berdoa,) “Wahai Tuhanku, selamatkanlah aku dan keluargaku dari apa yang mereka perbuat.”',
        'sumber' => 'QS. Asy-Syu’ara: 169',
        'catatan' => 'Doa Nabi Luth memohon keselamatan diri dan keluarganya dari perbuatan kaumnya.',
      ),
      5 => 
      array (
        'judul' => 'Doa Nabi Yusuf',
        'arab' => '۞ رَبِّ قَدْ اٰتَيْتَنِيْ مِنَ الْمُلْكِ وَعَلَّمْتَنِيْ مِنْ تَأْوِيْلِ الْاَحَادِيْثِۚ فَاطِرَ السَّمٰوٰتِ وَالْاَرْضِۗ اَنْتَ وَلِيّٖ فِى الدُّنْيَا وَالْاٰخِرَةِۚ تَوَفَّنِيْ مُسْلِمًا وَّاَلْحِقْنِيْ بِالصّٰلِحِيْنَ',
        'latin' => 'Rabbi qad ātaitanī minal-mulki wa ‘allamtanī min ta\'wīlil-aḥādīṡ(i), fāṭiras-samāwāti wal-arḍ(i), anta waliyyī fid-dun-yā wal-ākhirah(ti), tawaffanī muslimaw wa alḥiqnī biṣ-ṣāliḥīn(a).',
        'arti' => 'Tuhanku, sungguh Engkau telah menganugerahkan kepadaku sebagian kekuasaan dan telah mengajarkan kepadaku sebagian takwil mimpi. (Wahai Tuhan) pencipta langit dan bumi, Engkaulah pelindungku di dunia dan di akhirat. Wafatkanlah aku dalam keadaan muslim dan gabungkanlah aku dengan orang-orang saleh.”',
        'sumber' => 'QS. Yusuf: 101',
        'catatan' => 'Doa Nabi Yusuf agar diwafatkan sebagai muslim dan digabungkan dengan orang-orang saleh.',
      ),
      6 => 
      array (
        'judul' => 'Doa Nabi Ayyub',
        'arab' => '۞ وَاَيُّوْبَ اِذْ نَادٰى رَبَّهٗٓ اَنِّيْ مَسَّنِيَ الضُّرُّ وَاَنْتَ اَرْحَمُ الرّٰحِمِيْنَ ۚ',
        'latin' => 'Wa ayyūba iż nādā rabbahū annī massaniyaḍ-ḍurru wa anta arḥamur-rāḥimīn(a).',
        'arti' => '(Ingatlah) Ayyub ketika dia berdoa kepada Tuhannya, “(Ya Tuhanku,) sesungguhnya aku telah ditimpa penyakit, padahal Engkau Tuhan Yang Maha Penyayang dari semua yang penyayang.”',
        'sumber' => 'QS. Al-Anbiya: 83',
        'catatan' => 'Doa Nabi Ayyub ketika ditimpa penyakit, kehilangan harta, dan keluarganya.',
      ),
      7 => 
      array (
        'judul' => 'Doa Nabi Yunus',
        'arab' => 'وَذَا النُّوْنِ اِذْ ذَّهَبَ مُغَاضِبًا فَظَنَّ اَنْ لَّنْ نَّقْدِرَ عَلَيْهِ فَنَادٰى فِى الظُّلُمٰتِ اَنْ لَّآ اِلٰهَ اِلَّآ اَنْتَ سُبْحٰنَكَ اِنِّيْ كُنْتُ مِنَ الظّٰلِمِيْنَ ۚ',
        'latin' => 'Wa żan-nūni iż żahaba mugāḍiban fa ẓanna allan naqdira ‘alaihi fa nādā fiẓ-ẓulumāti allā ilāha illā anta subḥānaka innī kuntu minaẓ-ẓālimīn(a).',
        'arti' => '(Ingatlah pula) Zun Nun (Yunus) ketika dia pergi dalam keadaan marah, lalu dia menyangka bahwa Kami tidak akan menyulitkannya. Maka, dia berdoa dalam kegelapan yang berlapis-lapis, “Tidak ada tuhan selain Engkau. Maha Suci Engkau. Sesungguhnya aku termasuk orang-orang zalim.”',
        'sumber' => 'QS. Al-Anbiya: 87',
        'catatan' => 'Doa Nabi Yunus di dalam perut ikan; tidak seorang muslim pun yang berdoa dengannya melainkan Allah mengabulkannya.',
      ),
      8 => 
      array (
        'judul' => 'Doa Nabi Musa',
        'arab' => 'قَالَ رَبِّ اِنِّيْ ظَلَمْتُ نَفْسِيْ فَاغْفِرْ لِيْ فَغَفَرَ لَهٗ ۗاِنَّهٗ هُوَ الْغَفُوْرُ الرَّحِيْمُ',
        'latin' => 'Qāla rabbi innī ẓalamtu nafsī fagfir lī fagafara lah(ū), innahū huwal-gafūrur-raḥīm(u).',
        'arti' => 'Dia (Musa) berdoa, “Ya Tuhanku, sesungguhnya aku telah menzalimi diriku sendiri, maka ampunilah aku.” Dia (Allah) lalu mengampuninya. Sesungguhnya Dialah Yang Maha Pengampun lagi Maha Penyayang.',
        'sumber' => 'QS. Al-Qashash: 16',
        'catatan' => 'Doa taubat Nabi Musa setelah peristiwa di Mesir.',
      ),
      9 => 
      array (
        'judul' => 'Doa Nabi Musa dan Kaumnya',
        'arab' => 'فَقَالُوْا عَلَى اللّٰهِ تَوَكَّلْنَا ۚرَبَّنَا لَا تَجْعَلْنَا فِتْنَةً لِّلْقَوْمِ الظّٰلِمِيْنَ
وَنَجِّنَا بِرَحْمَتِكَ مِنَ الْقَوْمِ الْكٰفِرِيْنَ',
        'latin' => 'Fa qālū ‘alallāhi tawakkalnā, rabbanā lā taj‘alnā fitnatal lil-qaumiẓ-ẓālimīn(a).
Wa najjinā biraḥmatika minal-qaumil-kāfirīn(a).',
        'arti' => 'Mereka pun berkata, “Kepada Allahlah kami bertawakal. Ya Tuhan kami, janganlah Engkau jadikan kami (sasaran) fitnah bagi kaum yang zalim.
Selamatkanlah pula kami dengan rahmat-Mu dari kaum yang kafir.”',
        'sumber' => 'QS. Yunus: 85–86',
        'catatan' => 'Doa kaum Nabi Musa agar tidak dijadikan sasaran fitnah orang zalim dan diselamatkan dengan rahmat Allah.',
      ),
      10 => 
      array (
        'judul' => 'Doa Nabi Sulaiman',
        'arab' => 'فَتَبَسَّمَ ضَاحِكًا مِّنْ قَوْلِهَا وَقَالَ رَبِّ اَوْزِعْنِيْٓ اَنْ اَشْكُرَ نِعْمَتَكَ الَّتِيْٓ اَنْعَمْتَ عَلَيَّ وَعَلٰى وَالِدَيَّ وَاَنْ اَعْمَلَ صَالِحًا تَرْضٰىهُ وَاَدْخِلْنِيْ بِرَحْمَتِكَ فِيْ عِبَادِكَ الصّٰلِحِيْنَ',
        'latin' => 'Fatabassama ḍāḥikam min qaulihā wa qāla rabbi auzi‘nī an asykura ni‘matakal-latī an‘amta ‘alayya wa ‘alā wālidayya wa an a‘mala ṣāliḥan tarḍāhu wa adkhilnī biraḥmatika fī ‘ibādikaṣ-ṣāliḥīn(a).',
        'arti' => 'Dia (Sulaiman) tersenyum seraya tertawa karena (mendengar) perkataan semut itu. Dia berdoa, “Ya Tuhanku, anugerahkanlah aku (ilham dan kemampuan) untuk tetap mensyukuri nikmat-Mu yang telah Engkau anugerahkan kepadaku dan kepada kedua orang tuaku dan untuk tetap mengerjakan kebajikan yang Engkau ridai. (Aku memohon pula) masukkanlah aku dengan rahmat-Mu ke dalam golongan hamba-hamba-Mu yang saleh.”',
        'sumber' => 'QS. An-Naml: 19',
        'catatan' => 'Doa Nabi Sulaiman agar dianugerahi ilham untuk bersyukur atas nikmat dan beramal saleh.',
      ),
      11 => 
      array (
        'judul' => 'Doa Nabi Zakariya',
        'arab' => 'قَالَ رَبِّ اِنِّيْ وَهَنَ الْعَظْمُ مِنِّيْ وَاشْتَعَلَ الرَّأْسُ شَيْبًا وَّلَمْ اَكُنْۢ بِدُعَاۤىِٕكَ رَبِّ شَقِيًّا
وَاِنِّيْ خِفْتُ الْمَوَالِيَ مِنْ وَّرَاۤءِيْ وَكَانَتِ امْرَاَتِيْ عَاقِرًا فَهَبْ لِيْ مِنْ لَّدُنْكَ وَلِيًّا ۙ
يَّرِثُنِيْ وَيَرِثُ مِنْ اٰلِ يَعْقُوْبَ وَاجْعَلْهُ رَبِّ رَضِيًّا',
        'latin' => 'Qāla rabbi innī wahanal-‘aẓmu minnī wasyta‘alar-ra\'su syaibaw wa lam akum bidu‘ā\'ika rabbi syaqiyyā(n).
Wa innī khiftul-mawāliya miw warā\'ī wa kānatimra\'atī ‘āqiran fahab lī mil ladunka waliyyā(n).
Yariṡunī wa yariṡu min āli ya‘qūba waj‘alhu rabbi raḍiyyā(n).',
        'arti' => 'Dia (Zakaria) berkata, “Wahai Tuhanku, sesungguhnya tulangku telah lemah, kepalaku telah dipenuhi uban, dan aku tidak pernah kecewa dalam berdoa kepada-Mu, wahai Tuhanku.
Sesungguhnya aku khawatir terhadap keluargaku sepeninggalku, sedangkan istriku adalah seorang yang mandul. Anugerahilah aku seorang anak dari sisi-Mu.
(Seorang anak) yang akan mewarisi aku dan keluarga Ya‘qub serta jadikanlah dia, wahai Tuhanku, seorang yang diridai.”',
        'sumber' => 'QS. Maryam: 4–6',
        'catatan' => 'Doa Nabi Zakariya memohon keturunan yang mewarisi kenabian dan keridhaan Allah.',
      ),
      12 => 
      array (
        'judul' => 'Doa Nabi Isa',
        'arab' => 'قَالَ عِيْسَى ابْنُ مَرْيَمَ اللّٰهُمَّ رَبَّنَآ اَنْزِلْ عَلَيْنَا مَاۤىِٕدَةً مِّنَ السَّمَاۤءِ تَكُوْنُ لَنَا عِيْدًا لِّاَوَّلِنَا وَاٰخِرِنَا وَاٰيَةً مِّنْكَ وَارْزُقْنَا وَاَنْتَ خَيْرُ الرّٰزِقِيْنَ',
        'latin' => 'Qāla ‘īsabnu maryamallāhumma rabbanā anzil ‘alainā mā\'idatam minas-samā\'i takūnu lanā ‘īdal li\'awwalinā wa ākhirinā wa āyatam minka warzuqnā wa anta khairur-rāziqīn(a).',
        'arti' => 'Isa putra Maryam berdoa, “Ya Allah Tuhan kami, turunkanlah kepada kami hidangan dari langit (yang hari turunnya) akan menjadi hari raya bagi kami, yaitu bagi orang-orang yang sekarang bersama kami maupun yang datang setelah kami, dan menjadi tanda bagi kekuasaan-Mu. Berilah kami rezeki. Engkaulah sebaik-baik pemberi rezeki.”',
        'sumber' => 'QS. Al-Ma’idah: 114',
        'catatan' => 'Doa Nabi Isa ketika memohon hidangan dari langit sebagai tanda kebesaran Allah.',
      ),
      13 => 
      array (
        'judul' => 'Doa Nabi Muhammad saw.',
        'arab' => 'وَقُلْ رَّبِّ اَدْخِلْنِيْ مُدْخَلَ صِدْقٍ وَّاَخْرِجْنِيْ مُخْرَجَ صِدْقٍ وَّاجْعَلْ لِّيْ مِنْ لَّدُنْكَ سُلْطٰنًا نَّصِيْرًا',
        'latin' => 'Wa qur rabbi adkhilnī mudkhala ṣidqiw wa akhrijnī mukhraja ṣidqiw waj‘al lī mil ladunka sulṭānan naṣīrā(n).',
        'arti' => 'Katakanlah (Nabi Muhammad), “Ya Tuhanku, masukkan aku (ke tempat dan keadaan apa saja) dengan cara yang benar, keluarkan (pula) aku dengan cara yang benar, dan berikanlah kepadaku dari sisi-Mu kekuasaan yang dapat menolong(-ku).',
        'sumber' => 'QS. Al-Isra: 80',
        'catatan' => 'Doa yang Allah perintahkan kepada Nabi Muhammad: memohon tempat masuk dan keluar yang benar serta kekuatan dari Allah.',
      ),
    ),
  ),
  'doa-kematian' => 
  array (
    'judul' => 'Doa Kematian',
    'ikon' => 'bulan',
    'keterangan' => 'Doa takziah, ziarah kubur, talqin, qasidah di makam wali, serta doa untuk jenazah laki-laki dan perempuan.',
    'urutan' => 12,
    'doa' => 
    array (
      0 => 
      array (
        'judul' => 'Doa Saat Takziah',
        'arab' => 'إِنَّ لِلّٰهِ مَا أَخَذَ، وَلَهُ مَا أَعْطَى، وَكُلُّ شَيْءٍ عِنْدَهُ بِأَجَلٍ مُسَمًّى',
        'latin' => 'Inna lillāhi mā akhaża, wa lahū mā a‘ṭā, wa kullu syai’in ‘indahū bi’ajalin musammā.',
        'arti' => 'Sesungguhnya milik Allah apa yang Dia ambil, dan milik-Nya apa yang Dia berikan; segala sesuatu di sisi-Nya memiliki waktu yang ditentukan.',
        'sumber' => 'HR. Bukhari no. 1284, Muslim no. 923',
        'catatan' => 'Ucapan yang diajarkan Rasulullah saat menghibur keluarga yang berduka, lalu dianjurkan mendoakan kebaikan bagi mereka.',
      ),
      1 => 
      array (
        'judul' => 'Doa Saat Ziarah Kubur',
        'arab' => 'اَلسَّلَامُ عَلَيْكُمْ أَهْلَ الدِّيَارِ مِنَ الْمُؤْمِنِينَ وَالْمُسْلِمِينَ، وَإِنَّا إِنْ شَاءَ اللّٰهُ بِكُمْ لَاحِقُونَ، نَسْأَلُ اللّٰهَ لَنَا وَلَكُمُ الْعَافِيَةَ',
        'latin' => 'As-salāmu ‘alaikum ahlad-diyāri minal-mu’minīna wal-muslimīn, wa innā in syā’allāhu bikum lāḥiqūn, nas’alullāha lanā wa lakumul-‘āfiyah.',
        'arti' => 'Salam sejahtera atas kalian, penghuni kubur dari kaum mukmin dan muslim. Sesungguhnya kami, insya Allah, akan menyusul kalian. Kami memohon keselamatan kepada Allah untuk kami dan untuk kalian.',
        'sumber' => 'HR. Muslim no. 975',
        'catatan' => 'Dibaca saat memasuki area pemakaman, menghadap ahli kubur; disunnahkan pula membaca Yasin dan mendoakan mereka.',
      ),
      2 => 
      array (
        'judul' => 'Talqin Mayit di Kuburan',
        'arab' => 'لَا إِلٰهَ إِلَّا اللّٰهُ
يُثَبِّتُ اللّٰهُ الَّذِيْنَ اٰمَنُوْا بِالْقَوْلِ الثَّابِتِ فِى الْحَيٰوةِ الدُّنْيَا وَفِى الْاٰخِرَةِۚ وَيُضِلُّ اللّٰهُ الظّٰلِمِيْنَۗ وَيَفْعَلُ اللّٰهُ مَا يَشَاۤءُ ࣖ',
        'latin' => 'Lā ilāha illallāh.
Yuṡabbitullāhul-lażīna āmanū bil-qauliṣ-ṣābiti fil-ḥayātid-dun-yā wa fil-ākhirah(ti), wa yuḍillullāhuẓ-ẓālimīn(a), wa yaf‘alullāhu mā yasyā\'(u).',
        'arti' => 'Tiada tuhan selain Allah.
Allah meneguhkan orang-orang yang beriman dengan ucapan yang teguh dalam kehidupan di dunia dan di akhirat. Allah menyesatkan orang-orang yang zalim, dan Allah berbuat apa yang Dia kehendaki.',
        'sumber' => 'HR. Muslim no. 916; QS. Ibrahim: 27',
        'catatan' => 'Rasulullah bersabda: “Talqinlah orang yang akan mati di antara kalian dengan lā ilāha illallāh.” Di kuburan lazim dibaca: “Yā fulān (sebut namanya), qul: lā ilāha illallāh…”, lalu ditutup dengan ayat di atas agar Allah meneguhkan mayit.',
      ),
      3 => 
      array (
        'judul' => 'Qasidah di Makam Wali',
        'arab' => 'يَا رَبِّ بِالْمُصْطَفَى بَلِّغْ مَقَاصِدَنَا، وَاغْفِرْ لَنَا مَا مَضَى يَا وَاسِعَ الْكَرَمِ',
        'latin' => 'Yā Rabbi bil-Muṣṭafā ballig maqāṣidanā, wagfir lanā mā maḍā yā wāsi‘al-karam.',
        'arti' => 'Wahai Tuhanku, dengan berkah Al-Mushthafa (Nabi Muhammad), sampaikanlah maksud-maksud kami, dan ampunilah dosa kami yang telah lalu, wahai Yang Maha Luas kemurahan-Nya.',
        'sumber' => 'Qasidah Burdah (Imam Al-Bushiri)',
        'catatan' => 'Bait qasidah yang masyhur dibaca di makam para wali dan dalam majelis maulid; isinya bertawassul dengan berkah Nabi saw.',
      ),
      4 => 
      array (
        'judul' => 'Doa untuk Orang Meninggal (Laki-laki)',
        'arab' => 'اَللّٰهُمَّ اغْفِرْ لَهُ وَارْحَمْهُ، وَعَافِهِ وَاعْفُ عَنْهُ، وَأَكْرِمْ نُزُلَهُ، وَوَسِّعْ مُدْخَلَهُ، وَاغْسِلْهُ بِالْمَاءِ وَالثَّلْجِ وَالْبَرَدِ، وَنَقِّهِ مِنَ الْخَطَايَا كَمَا يُنَقَّى الثَّوْبُ الْأَبْيَضُ مِنَ الدَّنَسِ',
        'latin' => 'Allāhummagfir lahū warḥamh, wa ‘āfihī wa‘fu ‘anh, wa akrim nuzulah, wa wassi‘ mudkhalah, wag-silhu bil-mā’i waṡ-ṡalji wal-barad, wa naqqihī minal-khaṭāyā kamā yunaqqaṡ-ṡaubul-abyaḍu minad-danas.',
        'arti' => 'Ya Allah, ampunilah dia, rahmatilah dia, selamatkanlah dan maafkanlah dia. Muliakanlah tempatnya, luaskanlah kuburnya, mandikanlah dia dengan air, salju, dan embun, serta bersihkanlah dia dari dosa-dosa sebagaimana kain putih dibersihkan dari kotoran.',
        'sumber' => 'HR. Muslim no. 963',
        'catatan' => 'Dibaca dalam shalat jenazah setelah takbir ketiga. Untuk jenazah perempuan, gunakan lafaz pada doa berikutnya.',
      ),
      5 => 
      array (
        'judul' => 'Doa untuk Orang Meninggal (Perempuan)',
        'arab' => 'اَللّٰهُمَّ اغْفِرْ لَهَا وَارْحَمْهَا، وَعَافِهَا وَاعْفُ عَنْهَا، وَأَكْرِمْ نُزُلَهَا، وَوَسِّعْ مُدْخَلَهَا، وَاغْسِلْهَا بِالْمَاءِ وَالثَّلْجِ وَالْبَرَدِ، وَنَقِّهَا مِنَ الْخَطَايَا كَمَا يُنَقَّى الثَّوْبُ الْأَبْيَضُ مِنَ الدَّنَسِ',
        'latin' => 'Allāhummagfir lahā warḥamhā, wa ‘āfihā wa‘fu ‘anhā, wa akrim nuzulahā, wa wassi‘ mudkhalahā, wag-silhā bil-mā’i waṡ-ṡalji wal-barad, wa naqqihā minal-khaṭāyā kamā yunaqqaṡ-ṡaubul-abyaḍu minad-danas.',
        'arti' => 'Ya Allah, ampunilah dia (perempuan), rahmatilah dia, selamatkanlah dan maafkanlah dia. Muliakanlah tempatnya, luaskanlah kuburnya, mandikanlah dia dengan air, salju, dan embun, serta bersihkanlah dia dari dosa-dosa sebagaimana kain putih dibersihkan dari kotoran.',
        'sumber' => 'HR. Muslim no. 963',
        'catatan' => 'Lafaz mu’annats dari doa jenazah; dipakai bila jenazahnya perempuan.',
      ),
    ),
  ),
);
