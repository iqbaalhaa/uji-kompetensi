import type { NativeStackScreenProps } from '@react-navigation/native-stack';
import { useLayoutEffect } from 'react';
import { ActivityIndicator, Alert, FlatList, Pressable, RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { LoadingView } from '../components/LoadingView';
import { StateGalat } from '../components/StateGalat';
import { StateKosong } from '../components/StateKosong';
import { StatusBadge } from '../components/StatusBadge';
import { useAuth } from '../context/AuthContext';
import { usePermintaanList } from '../hooks/usePermintaanList';
import type { RootStackParamList } from '../navigation/AppNavigator';
import { DAFTAR_STATUS } from '../types/permintaan';
import { formatWaktu, label } from '../utils/format';

const FILTER = [null, ...DAFTAR_STATUS];

export function DaftarScreen({ navigation }: NativeStackScreenProps<RootStackParamList, 'Daftar'>) {
  const { user, logout } = useAuth();
  const { items, memuat, galat, status, setStatus, segarkan, muatLagi, cobaLagi } = usePermintaanList();
  const inset = useSafeAreaInsets();

  useLayoutEffect(() => {
    const bukaMenu = () =>
      Alert.alert('Menu', user?.nama, [
        { text: 'Batal', style: 'cancel' },
        { text: 'Pengaturan', onPress: () => navigation.navigate('Pengaturan') },
        { text: 'Keluar', style: 'destructive', onPress: logout },
      ]);
    navigation.setOptions({
      title: user?.nama ?? 'Permintaan',
      headerRight: () => (
        <Pressable style={styles.menu} onPress={bukaMenu} accessibilityRole="button" accessibilityLabel="Menu">
          <Text style={styles.teksMenu}>Menu</Text>
        </Pressable>
      ),
    });
  }, [navigation, user, logout]);

  return (
    <View style={styles.penuh}>
      <ScrollView horizontal style={styles.filter} contentContainerStyle={styles.isiFilter} showsHorizontalScrollIndicator={false}>
        {FILTER.map((s) => (
          <Pressable
            key={s ?? 'semua'}
            style={[styles.chip, s === status && styles.chipAktif]}
            onPress={() => setStatus(s)}
            accessibilityRole="button"
            accessibilityState={{ selected: s === status }}
          >
            <Text style={s === status ? styles.teksChipAktif : styles.teksChip}>{s ? label(s) : 'Semua'}</Text>
          </Pressable>
        ))}
      </ScrollView>

      {memuat === 'awal' ? (
        <LoadingView />
      ) : (
        <FlatList
          data={items}
          keyExtractor={(item) => String(item.id)}
          contentContainerStyle={[styles.isi, { paddingBottom: 12 + inset.bottom }]}
          refreshControl={<RefreshControl refreshing={memuat === 'segar'} onRefresh={segarkan} />}
          onEndReached={muatLagi}
          onEndReachedThreshold={0.3}
          renderItem={({ item }) => (
            <Pressable style={styles.kartu} onPress={() => navigation.navigate('Detail', { id: item.id })} accessibilityRole="button">
              <Text style={styles.nomor}>{item.nomor}</Text>
              <Text style={styles.judul}>{item.judul}</Text>
              <Text style={styles.redup}>{item.perangkat_daerah}</Text>
              <StatusBadge status={item.status} />
              <Text style={styles.redup}>Prioritas: {item.prioritas ? label(item.prioritas) : '-'}</Text>
              <Text style={styles.redup}>Diperbarui: {formatWaktu(item.updated_at)}</Text>
            </Pressable>
          )}
          ListEmptyComponent={galat ? undefined : <StateKosong pesan="Belum ada permintaan." />}
          // Galat (juga saat muat ulang atau halaman berikutnya) muncul di bawah data yang sudah ada.
          ListFooterComponent={
            galat ? (
              <StateGalat pesan={galat.pesan} onCobaLagi={cobaLagi} />
            ) : memuat === 'lanjut' ? (
              <ActivityIndicator color="#1D4ED8" />
            ) : undefined
          }
        />
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  penuh: { flex: 1 },
  menu: { paddingHorizontal: 8, paddingVertical: 12 },
  teksMenu: { color: '#1D4ED8', fontWeight: '600' },
  filter: { flexGrow: 0 },
  isiFilter: { padding: 12, gap: 8 },
  chip: { borderWidth: 1, borderColor: '#9CA3AF', borderRadius: 20, paddingHorizontal: 14, paddingVertical: 10 },
  chipAktif: { backgroundColor: '#111827', borderColor: '#111827' },
  teksChip: { color: '#111827' },
  teksChipAktif: { color: '#FFFFFF', fontWeight: '600' },
  isi: { padding: 12, gap: 10 },
  kartu: { backgroundColor: '#FFFFFF', borderRadius: 10, padding: 14, gap: 4, elevation: 1 },
  nomor: { color: '#4B5563', fontSize: 12 },
  judul: { color: '#111827', fontSize: 16, fontWeight: '600' },
  redup: { color: '#4B5563' },
});
