# Program Antrean Cetak Dokumen (Print Queue) menggunakan Queue (FIFO)

DETIK_PER_HALAMAN = 2      # estimasi waktu cetak per halaman
KAPASITAS = 5              # maksimal dokumen dalam antrean


class Queue:
    def __init__(self, kapasitas):
        self.data = []
        self.kapasitas = kapasitas

    def is_empty(self):
        return len(self.data) == 0

    def is_full(self):
        return len(self.data) == self.kapasitas

    def enqueue(self, item):
        if self.is_full():
            return False
        self.data.append(item)           # masuk dari belakang
        return True

    def dequeue(self):
        if self.is_empty():
            return None
        return self.data.pop(0)          # keluar dari depan

    def peek(self):
        if self.is_empty():
            return None
        return self.data[0]

    def size(self):
        return len(self.data)


def tambah_dokumen(antrean):
    nama = input("Nama dokumen    : ")
    try:
        halaman = int(input("Jumlah halaman  : "))
    except ValueError:
        print("Jumlah halaman harus berupa angka.")
        return
    if halaman <= 0:
        print("Jumlah halaman harus lebih dari 0.")
        return

    dokumen = {"nama": nama, "halaman": halaman}
    if antrean.enqueue(dokumen):
        print(f"Dokumen '{nama}' masuk antrean cetak (urutan ke-{antrean.size()}).")
    else:
        print("Antrean penuh! Tunggu hingga ada dokumen yang selesai dicetak.")


def cetak_dokumen(antrean):
    dokumen = antrean.dequeue()
    if dokumen is None:
        print("Antrean kosong, tidak ada dokumen yang dicetak.")
    else:
        waktu = dokumen["halaman"] * DETIK_PER_HALAMAN
        print(f"Mencetak '{dokumen['nama']}' ({dokumen['halaman']} halaman)...")
        print(f"Selesai dalam {waktu} detik.")


def tampilkan_antrean(antrean):
    if antrean.is_empty():
        print("Antrean kosong.")
        return
    print(f"\n{'No':<4}{'Nama Dokumen':<22}{'Halaman':<10}Estimasi Tunggu")
    total_tunggu = 0
    for i, dok in enumerate(antrean.data, start=1):
        print(f"{i:<4}{dok['nama']:<22}{dok['halaman']:<10}{total_tunggu} detik")
        total_tunggu += dok["halaman"] * DETIK_PER_HALAMAN
    print(f"\nJumlah dokumen: {antrean.size()}/{antrean.kapasitas}")


antrean_cetak = Queue(KAPASITAS)

while True:
    print("\n=== ANTREAN CETAK DOKUMEN ===")
    print("1. Tambah dokumen ke antrean")
    print("2. Cetak dokumen terdepan")
    print("3. Lihat dokumen berikutnya")
    print("4. Tampilkan seluruh antrean")
    print("5. Keluar")

    pilihan = input("Pilih menu: ")

    if pilihan == "1":
        tambah_dokumen(antrean_cetak)
    elif pilihan == "2":
        cetak_dokumen(antrean_cetak)
    elif pilihan == "3":
        berikutnya = antrean_cetak.peek()
        if berikutnya is None:
            print("Antrean kosong.")
        else:
            print(f"Dokumen berikutnya: {berikutnya['nama']} ({berikutnya['halaman']} halaman)")
    elif pilihan == "4":
        tampilkan_antrean(antrean_cetak)
    elif pilihan == "5":
        print("Program selesai.")
        break
    else:
        print("Pilihan tidak valid.")