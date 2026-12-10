import { StyleSheet, Text, View } from 'react-native';
import type { Status } from '../types/permintaan';
import { label } from '../utils/format';

const WARNA: Record<Status, [latar: string, teks: string]> = {
  diajukan: ['#E5E7EB', '#1F2937'],
  diverifikasi: ['#BAE6FD', '#0C4A6E'],
  ditolak: ['#B91C1C', '#FFFFFF'],
  disetujui: ['#1D4ED8', '#FFFFFF'],
  dikerjakan: ['#FDBA74', '#7C2D12'],
  selesai: ['#15803D', '#FFFFFF'],
};

export function StatusBadge({ status }: { status: Status }) {
  const [latar, teks] = WARNA[status];
  return (
    <View style={[styles.badge, { backgroundColor: latar }]}>
      <Text style={[styles.teks, { color: teks }]}>{label(status)}</Text>
    </View>
  );
}

const styles = StyleSheet.create({
  badge: { alignSelf: 'flex-start', borderRadius: 12, paddingHorizontal: 10, paddingVertical: 3 },
  teks: { fontSize: 12, fontWeight: '600' },
});
