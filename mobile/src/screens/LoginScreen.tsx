import type { NativeStackScreenProps } from '@react-navigation/native-stack';
import { useState } from 'react';
import { ActivityIndicator, KeyboardAvoidingView, Pressable, ScrollView, StyleSheet, Text, TextInput, View } from 'react-native';
import { useAuth } from '../context/AuthContext';
import type { RootStackParamList } from '../navigation/AppNavigator';
import type { ApiError } from '../services/apiClient';

type Galat = { umum?: string; login?: string; password?: string };

export function LoginScreen({ navigation }: NativeStackScreenProps<RootStackParamList, 'Login'>) {
  const { login, pesan } = useAuth();
  const [nama, setNama] = useState('');
  const [password, setPassword] = useState('');
  const [terlihat, setTerlihat] = useState(false);
  const [proses, setProses] = useState(false);
  const [galat, setGalat] = useState<Galat>({});

  const kirim = async () => {
    if (proses) return;
    const kosong: Galat = {
      login: nama.trim() ? undefined : 'Username atau email wajib diisi.',
      password: password ? undefined : 'Kata sandi wajib diisi.',
    };
    setGalat(kosong);
    if (kosong.login || kosong.password) return;

    setProses(true);
    try {
      await login(nama.trim(), password);
    } catch (e) {
      const err = e as ApiError;
      setGalat(
        err.errors
          ? { login: err.errors.login?.[0], password: err.errors.password?.[0] }
          : { umum: err.message },
      );
      setProses(false);
    }
  };

  const umum = galat.umum ?? pesan;

  return (
    <KeyboardAvoidingView style={styles.penuh} behavior="padding">
      <ScrollView contentContainerStyle={styles.isi} keyboardShouldPersistTaps="handled">
        <Text style={styles.judul}>Permintaan Aplikasi</Text>
        {umum && (
          <Text style={styles.galat} accessibilityLiveRegion="polite">
            {umum}
          </Text>
        )}

        <Text style={styles.label}>Username atau email</Text>
        <TextInput
          style={styles.input}
          value={nama}
          onChangeText={setNama}
          autoCapitalize="none"
          autoCorrect={false}
          accessibilityLabel="Username atau email"
        />
        {galat.login && <Text style={styles.galat}>{galat.login}</Text>}

        <Text style={styles.label}>Kata sandi</Text>
        <View style={styles.baris}>
          <TextInput
            style={[styles.input, styles.lebar]}
            value={password}
            onChangeText={setPassword}
            secureTextEntry={!terlihat}
            autoCapitalize="none"
            autoCorrect={false}
            onSubmitEditing={kirim}
            accessibilityLabel="Kata sandi"
          />
          <Pressable style={styles.tautan} onPress={() => setTerlihat(!terlihat)} accessibilityRole="button">
            <Text style={styles.teksTautan}>{terlihat ? 'Sembunyikan' : 'Tampilkan'}</Text>
          </Pressable>
        </View>
        {galat.password && <Text style={styles.galat}>{galat.password}</Text>}

        <Pressable
          style={[styles.tombol, proses && styles.nonaktif]}
          onPress={kirim}
          disabled={proses}
          accessibilityRole="button"
          accessibilityLabel="Masuk"
        >
          {proses ? <ActivityIndicator color="#FFFFFF" /> : <Text style={styles.teksTombol}>Masuk</Text>}
        </Pressable>

        <Pressable style={styles.tautan} onPress={() => navigation.navigate('Pengaturan')} accessibilityRole="button">
          <Text style={styles.teksTautan}>Pengaturan server</Text>
        </Pressable>
      </ScrollView>
    </KeyboardAvoidingView>
  );
}

const styles = StyleSheet.create({
  penuh: { flex: 1 },
  isi: { flexGrow: 1, justifyContent: 'center', padding: 24, gap: 8 },
  judul: { fontSize: 24, fontWeight: '700', textAlign: 'center', marginBottom: 16, color: '#111827' },
  label: { color: '#374151', marginTop: 8 },
  input: { borderWidth: 1, borderColor: '#9CA3AF', borderRadius: 8, paddingHorizontal: 12, paddingVertical: 10, color: '#111827', backgroundColor: '#FFFFFF' },
  baris: { flexDirection: 'row', alignItems: 'center', gap: 8 },
  lebar: { flex: 1 },
  galat: { color: '#B91C1C' },
  tombol: { backgroundColor: '#1D4ED8', borderRadius: 8, padding: 14, alignItems: 'center', marginTop: 16 },
  nonaktif: { opacity: 0.6 },
  teksTombol: { color: '#FFFFFF', fontWeight: '600' },
  tautan: { padding: 12, alignItems: 'center' },
  teksTautan: { color: '#1D4ED8', fontWeight: '600' },
});
