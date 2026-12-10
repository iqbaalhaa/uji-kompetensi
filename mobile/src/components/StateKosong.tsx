import { StyleSheet, Text, View } from 'react-native';

export function StateKosong({ pesan }: { pesan: string }) {
  return (
    <View style={styles.wadah}>
      <Text style={styles.teks}>{pesan}</Text>
    </View>
  );
}

const styles = StyleSheet.create({
  wadah: { alignItems: 'center', padding: 32 },
  teks: { color: '#4B5563', textAlign: 'center' },
});
