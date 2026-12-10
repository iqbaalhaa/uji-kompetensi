import { ActivityIndicator, StyleSheet, View } from 'react-native';

export function LoadingView() {
  return (
    <View style={styles.wadah}>
      <ActivityIndicator size="large" color="#1D4ED8" accessibilityLabel="Memuat" />
    </View>
  );
}

const styles = StyleSheet.create({
  wadah: { flex: 1, alignItems: 'center', justifyContent: 'center' },
});
