from abc import ABC, abstractmethod

# 1. Abstraction
class Pakaian(ABC):
    def __init__(self, nama, harga): # 2. Constructor
        self.nama = nama
        self._harga = harga

    # 3. Getter & Setter
    @property
    def harga(self): return self._harga
    @harga.setter
    def harga(self, val): self._harga = val

    @abstractmethod
    def info(self): pass

# 4. Dua Kelas Induk (Atasan & Bawahan)
class Atasan(Pakaian):
    def info(self): return f"Atasan: {self.nama} - Rp{self.harga}"

class Bawahan(Pakaian):
    def info(self): return f"Bawahan: {self.nama} - Rp{self.harga}"

# 5. Tiga Kelas Anak (Inheritance & Polymorphism via Overriding)
class Kaos(Atasan):
    def info(self): return f"Kaos: {self.nama} - Rp{self.harga}"

class Kemeja(Atasan):
    def info(self): return f"Kemeja: {self.nama} - Rp{self.harga}"

class Jeans(Bawahan):
    def info(self): return f"Jeans: {self.nama} - Rp{self.harga}"

# Eksekusi
gudang = [Kaos("Polos", 50000), Kemeja("Flanel", 120000), Jeans("Levis", 250000)]
gudang[0].harga = 45000 # Test setter

for item in gudang:
    print(item.info()) # Test polymorphism
