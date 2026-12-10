import type { NativeStackScreenProps } from '@react-navigation/native-stack';
import { type ReactNode, useCallback, useEffect, useState } from 'react';
import { RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { LoadingView } from '../components/LoadingView';
import { StateGalat } from '../components/StateGalat';
import { StatusBadge } from '../components/StatusBadge';
import type { RootStackParamList } from '../navigation/AppNavigator';
import type { ApiError } from '../services/apiClient';
import { detailPermintaan } from '../services/permintaanService';
import type { PermintaanDetail, Riwayat } from '../types/permintaan';
import { formatTanggal, formatUkuran, formatWaktu, label } from '../utils/format';

export function DetailScreen({ route }: NativeStackScreenProps<RootStackParamList, 'Detail'>) {
  const { id } = route.params;
  const [data, setData] = useState<PermintaanDetail | null>(null);
  const [galat, setGalat] = useState<string | null>(null);
  const [memuat, setMemuat] = useState(true);
  const inset = useSafeAreaInsets();

  const muat = useCallback(async () => {
    setMemuat(true);
    setGalat(null);
    try {
      setData(await detailPermintaan(id));
    } catch (e) {
      const { status, message } = e as ApiError;
      // Hak dicabut atau data dihapus: jangan tampilkan data lama.
      if (status === 403 || status === 404) setData(null);
      setGalat(message);
    } finally {
      setMemuat(false);
    }
  }, [id]);

  useEffect(() => {
    muat();
  }, [muat]);

  if (!data && memuat) return <LoadingView />;

  return (
    <ScrollView
      contentContainerStyle={[styles.isi, { paddingBottom: 12 + inset.bottom }]}
      refreshControl={<RefreshControl refreshing={memuat} onRefresh={muat} />}
    >
      {galat && <StateGalat pesan={galat} onCobaLagi={muat} />}
      {data && (
        <>
          <Bagian>
            <Text style={styles.redup}>{data.nomor}</Text>
            <Text style={styles.judul}>{data.judul}</Text>
            <StatusBadge status={data.status} />
            <Baris nama="Jenis" nilai={label(data.jenis)} />
            <Baris nama="Prioritas" nilai={data.prioritas ? label(data.prioritas) : '-'} />
            <Baris nama="Perangkat daerah" nilai={data.perangkat_daerah} />
            <Baris nama="Pemohon" nilai={data.pemohon.nama} />
            <Baris nama="Developer" nilai={data.developer?.nama ?? '-'} />
            <Baris nama="Target" nilai={formatTanggal(data.target_tanggal)} />
            <Baris nama="Diajukan" nilai={formatWaktu(data.created_at)} />
            <Baris nama="Diperbarui" nilai={formatWaktu(data.updated_at)} />
          </Bagian>

          <Bagian judul="Deskripsi">
            <Text style={styles.teks}>{data.deskripsi}</Text>
          </Bagian>

          {data.alasan_penolakan && (
            <Bagian judul="Alasan penolakan">
              <Text style={styles.penolakan}>{data.alasan_penolakan}</Text>
            </Bagian>
          )}

          <Bagian judul="Lampiran">
            {data.lampiran.length === 0 && <Text style={styles.redup}>Tidak ada lampiran.</Text>}
            {data.lampiran.map((l) => (
              <Text key={l.id} style={styles.teks}>
                {l.nama_file} ({formatUkuran(l.ukuran)})
              </Text>
            ))}
          </Bagian>

          <Bagian judul="Riwayat status">
            {data.riwayat.map((r) => (
              <Langkah key={r.id} riwayat={r} />
            ))}
          </Bagian>
        </>
      )}
    </ScrollView>
  );
}

function Bagian({ judul, children }: { judul?: string; children: ReactNode }) {
  return (
    <View style={styles.kartu}>
      {judul && <Text style={styles.subjudul}>{judul}</Text>}
      {children}
    </View>
  );
}

function Baris({ nama, nilai }: { nama: string; nilai: string }) {
  return (
    <Text style={styles.teks}>
      <Text style={styles.redup}>{nama}: </Text>
      {nilai}
    </Text>
  );
}

function Langkah({ riwayat: r }: { riwayat: Riwayat }) {
  const perubahan =
    r.status_dari === r.status_ke
      ? 'Catatan progres'
      : r.status_dari
        ? `${label(r.status_dari)} → ${label(r.status_ke)}`
        : label(r.status_ke);

  return (
    <View style={styles.langkah}>
      <Text style={styles.redup}>{formatWaktu(r.waktu)}</Text>
      <Text style={styles.perubahan}>{perubahan}</Text>
      <Text style={styles.teks}>
        {r.oleh.nama} ({label(r.oleh.peran)})
      </Text>
      {r.catatan && <Text style={styles.redup}>{r.catatan}</Text>}
    </View>
  );
}

const styles = StyleSheet.create({
  isi: { padding: 12, gap: 10 },
  kartu: { backgroundColor: '#FFFFFF', borderRadius: 10, padding: 14, gap: 6, elevation: 1 },
  judul: { fontSize: 18, fontWeight: '700', color: '#111827' },
  subjudul: { fontSize: 15, fontWeight: '700', color: '#111827' },
  teks: { color: '#111827' },
  redup: { color: '#4B5563' },
  penolakan: { color: '#B91C1C' },
  langkah: { borderLeftWidth: 2, borderLeftColor: '#1D4ED8', paddingLeft: 12, paddingBottom: 8, gap: 2 },
  perubahan: { fontWeight: '600', color: '#111827' },
});
