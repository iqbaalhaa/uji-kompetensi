import { useEffect, useState } from 'react';
import { ActivityIndicator, Pressable, ScrollView, StyleSheet, Text, TextInput } from 'react-native';
import { useAuth } from '../context/AuthContext';
import { ujiKoneksi } from '../services/authService';
import { ambilApiUrl, simpanApiUrl } from '../services/settingsStorage';
import { rapikanUrl } from '../utils/url';

const URL_TIDAK_VALID = 'Alamat harus diawali http:// atau https://, contoh http://192.168.1.10:8000/api';

export function PengaturanScreen() {
  const { status, logout } = useAuth();
  const [url, setUrl] = useState('');
  const [proses, setProses] = useState<'simpan' | 'uji' | null>(null);
  const [hasil, setHasil] = useState<{ ok: boolean; pesan: string } | null>(null);

  useEffect(() => {
    ambilApiUrl().then(setUrl);
  }, []);

  const simpan = async () => {
    const bersih = rapikanUrl(url);
    if (!bersih) return setHasil({ ok: false, pesan: URL_TIDAK_VALID });
    setProses('simpan');
    // Token milik server lama tidak boleh terkirim ke server lain: keluar dulu.
    if (status === 'signedIn' && bersih !== (await ambilApiUrl())) await logout();
    await simpanApiUrl(bersih);
    setUrl(bersih);
    setProses(null);
    setHasil({ ok: true, pesan: 'Alamat server disimpan.' });
  };

  const uji = async () => {
    const bersih = rapikanUrl(url);
    if (!bersih) return setHasil({ ok: false, pesan: URL_TIDAK_VALID });
    setProses('uji');
    setHasil(null);
    try {
      await ujiKoneksi(bersih);
      setHasil({ ok: true, pesan: 'Koneksi berhasil.' });
    } catch (e) {
      setHasil({ ok: false, pesan: (e as Error).message });
    }
    setProses(null);
  };

  return (
    <ScrollView contentContainerStyle={styles.isi} keyboardShouldPersistTaps="handled">
      <Text style={styles.label}>Alamat server API</Text>
      <TextInput
        style={styles.input}
        value={url}
        onChangeText={(teks) => {
          setUrl(teks);
          setHasil(null);
        }}
        autoCapitalize="none"
        autoCorrect={false}
        keyboardType="url"
        accessibilityLabel="Alamat server API"
      />
      <Text style={styles.bantuan}>Emulator: http://10.0.2.2:8000/api{'\n'}Ponsel asli: http://IP-laptop:8000/api</Text>
      {status === 'signedIn' && <Text style={styles.bantuan}>Mengganti alamat server akan mengeluarkan Anda dari akun.</Text>}

      {hasil && (
        <Text style={hasil.ok ? styles.sukses : styles.galat} accessibilityLiveRegion="polite">
          {hasil.pesan}
        </Text>
      )}

      <Pressable style={styles.tombol} onPress={simpan} disabled={proses !== null} accessibilityRole="button">
        {proses === 'simpan' ? <ActivityIndicator color="#FFFFFF" /> : <Text style={styles.teksTombol}>Simpan</Text>}
      </Pressable>
      <Pressable style={styles.tombolGaris} onPress={uji} disabled={proses !== null} accessibilityRole="button">
        {proses === 'uji' ? <ActivityIndicator color="#1D4ED8" /> : <Text style={styles.teksGaris}>Uji koneksi</Text>}
      </Pressable>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  isi: { padding: 24, gap: 12 },
  label: { color: '#374151' },
  input: { borderWidth: 1, borderColor: '#9CA3AF', borderRadius: 8, paddingHorizontal: 12, paddingVertical: 10, color: '#111827', backgroundColor: '#FFFFFF' },
  bantuan: { color: '#4B5563' },
  sukses: { color: '#15803D' },
  galat: { color: '#B91C1C' },
  tombol: { backgroundColor: '#1D4ED8', borderRadius: 8, padding: 14, alignItems: 'center' },
  teksTombol: { color: '#FFFFFF', fontWeight: '600' },
  tombolGaris: { borderWidth: 1, borderColor: '#1D4ED8', borderRadius: 8, padding: 14, alignItems: 'center' },
  teksGaris: { color: '#1D4ED8', fontWeight: '600' },
});
