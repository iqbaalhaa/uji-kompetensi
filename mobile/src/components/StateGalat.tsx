import { Pressable, StyleSheet, Text, View } from 'react-native';

export function StateGalat({ pesan, onCobaLagi }: { pesan: string; onCobaLagi: () => void }) {
  return (
    <View style={styles.wadah} accessibilityLiveRegion="polite">
      <Text style={styles.teks}>{pesan}</Text>
      <Pressable style={styles.tombol} onPress={onCobaLagi} accessibilityRole="button">
        <Text style={styles.teksTombol}>Coba lagi</Text>
      </Pressable>
    </View>
  );
}

const styles = StyleSheet.create({
  wadah: { alignItems: 'center', padding: 24, gap: 12 },
  teks: { color: '#B91C1C', textAlign: 'center' },
  tombol: { backgroundColor: '#1D4ED8', borderRadius: 8, paddingHorizontal: 20, paddingVertical: 12 },
  teksTombol: { color: '#FFFFFF', fontWeight: '600' },
});
