package org.example;

import javafx.application.Application;
import javafx.geometry.Insets;
import javafx.geometry.Pos;
import javafx.scene.Scene;
import javafx.scene.control.Button;
import javafx.scene.control.Label;
import javafx.scene.control.TextField;
import javafx.scene.layout.HBox;
import javafx.scene.layout.VBox;
import javafx.scene.paint.Color;
import javafx.scene.text.Font;
import javafx.scene.text.FontWeight;
import javafx.stage.Stage;

public class Main extends Application {

    @Override
    public void start(Stage stage) {

        Label judul = new Label("APLIKASI PENGOLAHAN NILAI MAHASISWA");
        judul.setFont(Font.font("Arial", FontWeight.BOLD, 20));
        judul.setTextFill(Color.WHITE);

        TextField nama = new TextField();
        nama.setPromptText("Masukkan Nama Mahasiswa");

        TextField nim = new TextField();
        nim.setPromptText("Masukkan NIM");

        TextField prodi = new TextField();
        prodi.setPromptText("Masukkan Program Studi");

        TextField tugas = new TextField();
        tugas.setPromptText("Nilai Tugas");

        TextField uts = new TextField();
        uts.setPromptText("Nilai UTS");

        TextField uas = new TextField();
        uas.setPromptText("Nilai UAS");

        Label hasil = new Label("Hasil perhitungan akan muncul di sini");
        hasil.setTextFill(Color.WHITE);
        hasil.setFont(Font.font("Arial", 14));
        hasil.setWrapText(true);

        Button hitung = new Button("Hitung Nilai");
        Button reset = new Button("Reset");

        hitung.setStyle(
                "-fx-background-color: #2563eb;" +
                        "-fx-text-fill: white;" +
                        "-fx-font-weight: bold;" +
                        "-fx-padding: 10 25;"
        );

        reset.setStyle(
                "-fx-background-color: #64748b;" +
                        "-fx-text-fill: white;" +
                        "-fx-font-weight: bold;" +
                        "-fx-padding: 10 25;"
        );

        hitung.setOnAction(e -> {
            try {
                if (nama.getText().isEmpty() ||
                        nim.getText().isEmpty() ||
                        prodi.getText().isEmpty() ||
                        tugas.getText().isEmpty() ||
                        uts.getText().isEmpty() ||
                        uas.getText().isEmpty()) {

                    hasil.setText("Semua data harus diisi!");
                    return;
                }

                double nilaiTugas = Double.parseDouble(tugas.getText());
                double nilaiUTS = Double.parseDouble(uts.getText());
                double nilaiUAS = Double.parseDouble(uas.getText());

                if (nilaiTugas < 0 || nilaiTugas > 100 ||
                        nilaiUTS < 0 || nilaiUTS > 100 ||
                        nilaiUAS < 0 || nilaiUAS > 100) {

                    hasil.setText("Nilai harus 0 sampai 100!");
                    return;
                }

                double nilaiAkhir =
                        (nilaiTugas * 0.30) +
                                (nilaiUTS * 0.30) +
                                (nilaiUAS * 0.40);

                String grade;

                if (nilaiAkhir >= 80) {
                    grade = "A";
                } else if (nilaiAkhir >= 70) {
                    grade = "B";
                } else if (nilaiAkhir >= 60) {
                    grade = "C";
                } else if (nilaiAkhir >= 50) {
                    grade = "D";
                } else {
                    grade = "E";
                }

                String status;

                if (nilaiAkhir >= 60) {
                    status = "LULUS";
                } else {
                    status = "TIDAK LULUS";
                }

                hasil.setText(
                        "HASIL PENGOLAHAN NILAI\n\n" +
                                "Nama: " + nama.getText() + "\n" +
                                "NIM: " + nim.getText() + "\n" +
                                "Program Studi: " + prodi.getText() + "\n\n" +
                                "Nilai Akhir: " + String.format("%.2f", nilaiAkhir) + "\n" +
                                "Grade: " + grade + "\n" +
                                "Status: " + status
                );

            } catch (NumberFormatException ex) {
                hasil.setText("Nilai harus berupa angka!");
            }
        });

        reset.setOnAction(e -> {
            nama.clear();
            nim.clear();
            prodi.clear();
            tugas.clear();
            uts.clear();
            uas.clear();

            hasil.setText("Hasil perhitungan akan muncul di sini");
        });

        VBox form = new VBox(10);

        form.getChildren().addAll(
                new Label("Nama Mahasiswa"), nama,
                new Label("NIM"), nim,
                new Label("Program Studi"), prodi,
                new Label("Nilai Tugas (30%)"), tugas,
                new Label("Nilai UTS (30%)"), uts,
                new Label("Nilai UAS (40%)"), uas
        );

        form.setMaxWidth(350);

        for (javafx.scene.Node node : form.getChildren()) {
            if (node instanceof Label) {
                Label label = (Label) node;
                label.setTextFill(Color.WHITE);
                label.setFont(Font.font("Arial", FontWeight.BOLD, 12));
            }
        }

        HBox tombol = new HBox(15, hitung, reset);
        tombol.setAlignment(Pos.CENTER);

        Label watermark = new Label("Kelompok 45");
        watermark.setTextFill(Color.LIGHTBLUE);
        watermark.setFont(Font.font("Arial", FontWeight.BOLD, 12));

        VBox layout = new VBox(
                18,
                judul,
                form,
                tombol,
                hasil,
                watermark
        );

        layout.setAlignment(Pos.CENTER);
        layout.setPadding(new Insets(25));

        layout.setStyle(
                "-fx-background-color: linear-gradient(to bottom right, #0f172a, #1d4ed8);"
        );

        Scene scene = new Scene(layout, 600, 750);

        stage.setTitle("Pengolahan Nilai Mahasiswa");
        stage.setScene(scene);
        stage.setResizable(false);
        stage.show();
    }

    public static void main(String[] args) {
        launch(args);
    }
}

