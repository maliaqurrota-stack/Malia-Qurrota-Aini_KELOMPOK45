#include <iostream>

using namespace std;

int main() {
    int praktikum;
    int tugas;

    cout << "Masukkan jumlah praktikum: ";
    cin >> praktikum;

    cout << "Masukkan jumlah tugas: ";
    cin >> tugas;

    if (praktikum >= 2) {
        if (tugas >= 1) {
            cout << "Mahasiswa Tekkom mengikuti praktikum dan memiliki tugas" << endl;
        }
    }

    return 0;
}
