print("=== Praktikum Pemrograman Dasar 2026 ===") 
print("Modul 1 - Variabel, Tipe Data, dan Array\n") 
# Array 1 Dimensi 
Array_1D = ["Praktikum", "Pemrograman", "Dasar", 2026] 
print("--- Array 1 Dimensi ---") 
print(Array_1D,"\n") 
print(Array_1D[0]) 
print(Array_1D[2]) 
print(Array_1D[:2]) 
print(Array_1D[2:]) 
# Array 2 Dimensi 
Array_2D = [["satuan","puluhan","ratusan"], 
["1-9","10-99","100-999"]] 
print("\n--- Array 2 Dimensi ---") 
print(f"{Array_2D[0][0]}: {Array_2D[1][0]}") 
print(f"{Array_2D[0][1]}: {Array_2D[1][1]}") 
print(f"{Array_2D[0][2]}: {Array_2D[1][2]}")