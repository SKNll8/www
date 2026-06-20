import { useEffect } from 'react';
import Lightfall from './Lightfall';
import CardSections from './CardSections';

function App() {
  useEffect(() => {
    window.dispatchEvent(new CustomEvent('appMounted'));
  }, []);

  return (
    <>
      <div style={{ position: 'fixed', inset: 0, zIndex: -1, pointerEvents: 'none' }}>
        <Lightfall
          colors={['#A6C8FF', '#5227FF', '#FF9FFC']}
          backgroundColor="#0A29FF"
          speed={0.8}
          streakCount={6}
          streakWidth={1.2}
          streakLength={1.2}
          glow={1.5}
          density={0.8}
          twinkle={1}
          zoom={2.5}
          backgroundGlow={0.8}
          opacity={1}
          mouseInteraction={true}
          mouseStrength={1}
          mouseRadius={0.4}
        />
      </div>
      <CardSections />
    </>
  );
}

export default App;
