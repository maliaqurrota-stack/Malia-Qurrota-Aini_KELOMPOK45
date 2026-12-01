class Buku(object):
    # Atribut class Buku
    __judul = ""
    __penulis = []
    __harga = 0.0
    __tahun = 0

    def __init__(self, judul, penulis, harga, tahun):
        self.__judul = judul
        self.__penulis = penulis
        self.__harga = harga
        self.__tahun = tahun

    def setPenulis(self, penulisBaru):
        self.__penulis = penulisBaru

    def setHarga(self, hargaBaru):
        self.__harga = hargaBaru

    def getJudul(self):
        return self.__judul

    def getPenulis(self):
        for item in self.__penulis:
            print(item)

    def getHarga(self):
        return self.__harga

    def getTahun(self):
        return self.__tahun


# Membuat objek buku
buku1 = Buku(
    "Laskar Pelangi",
    ["Andrea Hirata", "Penulis Kedua"],
    95000.0,
    2005
)

print("Kelompok xx")
print("-- Data Buku Awal --")
print("Judul  :", buku1.getJudul())
print("Penulis:")
buku1.getPenulis()
print("Harga  : Rp", buku1.getHarga())
print("Tahun  :", buku1.getTahun())

# Mengubah data penulis dan harga
buku1.setPenulis(["Andrea Hirata", "Penulis Tambahan"])
buku1.setHarga(120000.0)

print("\n-- Data Buku Setelah Diubah --")
print("Judul  :", buku1.getJudul())
print("Penulis:")
buku1.getPenulis()
print("Harga  : Rp", buku1.getHarga())
print("Tahun  :", buku1.getTahun())
