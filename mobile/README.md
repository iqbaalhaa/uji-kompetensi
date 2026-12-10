# Permintaan Aplikasi (Android)

Aplikasi Expo (React Native, TypeScript) untuk melihat permintaan pengembangan aplikasi. Mendukung Android 7 ke atas (`minSdk` 24), termasuk Android 10+.

## Prasyarat

- Node.js 22.18 atau lebih baru
- JDK 17 atau 21
- Android SDK, dengan variabel `ANDROID_HOME` dan `JAVA_HOME` terisi (komponen yang kurang diunduh Gradle otomatis bila lisensi SDK sudah disetujui)

## Menjalankan

Jalankan backend agar bisa dijangkau dari jaringan: `php artisan serve --host=0.0.0.0 --port=8000` di folder `backend/`.

```bash
npm install
npx expo run:android          # build debug lalu pasang ke emulator/ponsel
npx expo start --android      # Expo Go / development server
```

Expo Go harus mendukung SDK yang sama dengan proyek ini. Bila tidak, pakai `npx expo run:android`.

## Alamat server

Buka **Pengaturan server** di layar masuk (atau **Menu > Pengaturan** di daftar), isi alamat, tekan **Uji koneksi**, lalu **Simpan**. Tidak perlu build ulang. Mengganti alamat saat sudah masuk akan mengeluarkan akun.

| Perangkat | Alamat |
|---|---|
| Emulator Android | `http://10.0.2.2:8000/api` (bawaan) |
| Ponsel asli | `http://IP-laptop:8000/api`, ponsel dan laptop di jaringan yang sama |

Nilai bawaan ada di `src/config.ts`. HTTP tanpa TLS diizinkan untuk server jaringan lokal.

## Membangun ulang APK

```bash
npx expo prebuild --platform android --clean
cd android
gradlew.bat assembleRelease   # Linux/macOS: ./gradlew assembleRelease
```

Hasil: `android/app/build/outputs/apk/release/app-release.apk`. APK ini ditandatangani dengan keystore debug, cukup untuk uji, bukan untuk rilis ke Play Store.

Cadangan lewat server Expo (perlu akun Expo):

```bash
npx eas-cli@latest login
npx eas-cli@latest build -p android --profile preview
```

## Pemeriksaan

```bash
npx tsc --noEmit
npx expo-doctor
node --test test/*.test.mjs
```
