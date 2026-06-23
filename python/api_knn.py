from flask import Flask, request, jsonify

import pandas as pd
import numpy as np

import pickle
import base64
import time

from io import BytesIO

from sklearn.model_selection import train_test_split

from sklearn.preprocessing import (
    LabelEncoder,
    MinMaxScaler
)

from sklearn.neighbors import KNeighborsClassifier

from sklearn.metrics import (
    accuracy_score,
    confusion_matrix,
    classification_report
)

# =========================================================
# INIT FLASK
# =========================================================

app = Flask(__name__)

# =========================================================
# TRAIN KNN API
# =========================================================

@app.route('/train_knn', methods=['POST'])
def train_knn():

    try:

        data = request.get_json()

        if not data:

            return jsonify({
                "success": False,
                "error": "Request JSON kosong"
            }), 400

        dataset = data.get('dataset', [])

        if len(dataset) == 0:

            return jsonify({
                "success": False,
                "error": "Dataset kosong"
            }), 400

        # =================================================
        # DATAFRAME
        # =================================================

        df = pd.DataFrame(dataset)

        numeric_cols = [

            'produksi_tbs',
            'rendeman_cpo',
            'produksi_kernel',
            'limbah_tandan_kosong',
            'limbah_cangkang',
            'limbah_serat'

        ]

        required_cols = numeric_cols + [
            'label',
            'varietas'
        ]

        for col in required_cols:

            if col not in df.columns:

                return jsonify({
                    "success": False,
                    "error": f"Kolom '{col}' tidak ditemukan"
                }), 400

        # =================================================
        # KONVERSI NUMERIK
        # =================================================

        for col in numeric_cols:

            df[col] = (
                df[col]
                .astype(str)
                .str.replace(",", ".", regex=False)
                .str.strip()
            )

            df[col] = pd.to_numeric(
                df[col],
                errors='coerce'
            )

        # =================================================
        # HAPUS NULL
        # =================================================

        df = df.dropna()

        if len(df) == 0:

            return jsonify({
                "success": False,
                "error": "Dataset kosong setelah preprocessing"
            }), 400

        # =================================================
        # FEATURE & TARGET
        # =================================================

        X = df[numeric_cols]

        y = df['label']

        indices = df.index

        # =================================================
        # ENCODE LABEL
        # =================================================

        le = LabelEncoder()

        y_encoded = le.fit_transform(y)

        labels = list(le.classes_)

        # =================================================
        # SPLIT DATA
        # =================================================

        train_split = float(
            data.get('train_split', 70)
        )

        if train_split < 50:
            train_split = 50

        if train_split > 95:
            train_split = 95

        test_size = 1 - (train_split / 100)

        (
            X_train,
            X_test,
            y_train,
            y_test,
            idx_train,
            idx_test

        ) = train_test_split(

            X,
            y_encoded,
            indices,

            test_size=test_size,

            random_state=42,

            stratify=y_encoded

        )

        # =================================================
        # NORMALISASI
        # =================================================

        scaler = MinMaxScaler()

        X_train_scaled = scaler.fit_transform(
            X_train
        )

        X_test_scaled = scaler.transform(
            X_test
        )

        # =================================================
        # PARAMETER K
        # =================================================

        k = int(data.get('k', 3))

        if k < 1:
            k = 1

        if k > len(X_train_scaled):
            k = len(X_train_scaled)

        # =================================================
        # MODEL KNN
        # =================================================

        model = KNeighborsClassifier(
            n_neighbors=k
        )

        # =================================================
        # TRAINING
        # =================================================

        start_time = time.time()

        model.fit(
            X_train_scaled,
            y_train
        )

        end_time = time.time()

        training_time = round(
            end_time - start_time,
            4
        )

        # =================================================
        # PREDIKSI
        # =================================================

        y_pred = model.predict(
            X_test_scaled
        )

        y_prob = model.predict_proba(
            X_test_scaled
        )

        accuracy = accuracy_score(
            y_test,
            y_pred
        )

        cm = confusion_matrix(
            y_test,
            y_pred
        )

        # =================================================
        # CLASSIFICATION REPORT
        # =================================================

        report_raw = classification_report(

            y_test,
            y_pred,

            target_names=labels,

            output_dict=True,

            zero_division=0

        )

        report = []

        for label in labels:

            report.append({

                "kelas": label,

                "precision": round(
                    float(report_raw[label]["precision"]),
                    3
                ),

                "recall": round(
                    float(report_raw[label]["recall"]),
                    3
                ),

                "f1": round(
                    float(report_raw[label]["f1-score"]),
                    3
                ),

                "support": int(
                    report_raw[label]["support"]
                )

            })

        report.append({

            "kelas": "accuracy",

            "precision": round(float(accuracy), 3),
            "recall": round(float(accuracy), 3),
            "f1": round(float(accuracy), 3),

            "support": int(len(y_test))

        })

        # =================================================
        # HASIL PREDIKSI
        # =================================================

        predictions = []

        X_test_original = scaler.inverse_transform(
            X_test_scaled
        )

        for i in range(len(X_test_scaled)):

            actual_label = le.inverse_transform(
                [y_test[i]]
            )[0]

            predicted_label = le.inverse_transform(
                [y_pred[i]]
            )[0]

            probability_dict = {

                labels[j]: round(
                    float(y_prob[i][j]) * 100,
                    2
                )

                for j in range(len(labels))

            }

            predictions.append({

                "produksi_tbs":
                    round(float(X_test_original[i][0]), 2),

                "rendeman_cpo":
                    round(float(X_test_original[i][1]), 2),

                "produksi_kernel":
                    round(float(X_test_original[i][2]), 2),

                "limbah_tandan_kosong":
                    round(float(X_test_original[i][3]), 2),

                "limbah_cangkang":
                    round(float(X_test_original[i][4]), 2),

                "limbah_serat":
                    round(float(X_test_original[i][5]), 2),

                "varietas":
                    str(df.loc[idx_test[i], 'varietas']),

                "actual":
                    str(actual_label),

                "prediction":
                    str(predicted_label),

                "probability":
                    probability_dict

            })

        # =================================================
        # SERIALIZE MODEL
        # =================================================

        model_bytes = BytesIO()

        pickle.dump({

            "model": model,

            "label_encoder": le,

            "scaler": scaler,

            "numeric_cols": numeric_cols,

            "k": k,

            "labels": labels

        }, model_bytes)

        model_bytes.seek(0)

        model_base64 = base64.b64encode(
            model_bytes.read()
        ).decode('utf-8')

        # =================================================
        # RESPONSE
        # =================================================

        return jsonify({

            "success": True,

            "accuracy": round(
                float(accuracy),
                4
            ),

            "labels": labels,

            "confusion_matrix":
                cm.tolist(),

            "report":
                report,

            "predictions":
                predictions,

            "training_time":
                training_time,

            "model_base64":
                model_base64,

            "preprocessing": {

                "total_data":
                    int(len(df)),

                "jumlah_train":
                    int(len(X_train_scaled)),

                "jumlah_test":
                    int(len(X_test_scaled)),

                "train_percentage":
                    int(train_split),

                "test_percentage":
                    int(100 - train_split)

            }

        })

    except Exception as e:

        return jsonify({

            "success": False,
            "error": str(e)

        }), 500

# =========================================================
# CLASSIFY MANUAL DATA
# =========================================================

@app.route('/classify', methods=['POST'])
def classify():

    try:

        start_time = time.time()

        data = request.get_json()

        if not data:

            return jsonify({
                "success": False,
                "error": "Request JSON kosong"
            }), 400

        model_base64 = data.get('model_base64')

        dataset = data.get('data', [])

        if not model_base64:

            return jsonify({
                "success": False,
                "error": "Model tidak diterima"
            }), 400

        if len(dataset) == 0:

            return jsonify({
                "success": False,
                "error": "Dataset kosong"
            }), 400

        # =================================================
        # LOAD MODEL
        # =================================================

        model_bytes = BytesIO(
            base64.b64decode(model_base64)
        )

        obj = pickle.load(model_bytes)

        model = obj['model']

        label_encoder = obj['label_encoder']

        scaler = obj['scaler']

        numeric_cols = obj['numeric_cols']

        # =================================================
        # PREDICTION
        # =================================================

        results = []

        for row in dataset:

            values = []

            for col in numeric_cols:

                if col not in row:

                    return jsonify({
                        "success": False,
                        "error": f"Kolom '{col}' tidak ditemukan pada data input"
                    }), 400

                values.append(
                    float(row[col])
                )

            X = pd.DataFrame(
                [values],
                columns=numeric_cols
            )

            X_scaled = scaler.transform(X)

            pred = model.predict(X_scaled)[0]

            pred_label = label_encoder.inverse_transform(
                [pred]
            )[0]

            proba = model.predict_proba(
                X_scaled
            )[0]

            probability = {

                label_encoder.classes_[i]:
                    round(float(proba[i]) * 100, 2)

                for i in range(len(proba))

            }

            results.append({

                "prediction":
                    str(pred_label),

                "probability":
                    probability

            })

        end_time = time.time()

        return jsonify({

            "success": True,

            "predictions":
                results,

            "execution_time":
                round(end_time - start_time, 4)

        })

    except Exception as e:

        return jsonify({

            "success": False,
            "error": str(e)

        }), 500

# =========================================================
# CLASSIFY FILE
# =========================================================

@app.route('/classify-file', methods=['POST'])
def classify_file():

    try:

        start_time = time.time()

        if 'file' not in request.files:

            return jsonify({
                "success": False,
                "error": "File tidak ditemukan"
            }), 400

        file = request.files['file']

        model_base64 = request.form.get(
            'model_base64'
        )

        if not model_base64:

            return jsonify({
                "success": False,
                "error": "Model tidak ditemukan"
            }), 400

        # =================================================
        # LOAD MODEL
        # =================================================

        model_bytes = BytesIO(
            base64.b64decode(model_base64)
        )

        obj = pickle.load(model_bytes)

        model = obj['model']

        label_encoder = obj['label_encoder']

        scaler = obj['scaler']

        numeric_cols = obj['numeric_cols']

        # =================================================
        # READ FILE
        # =================================================

        filename = file.filename.lower()

        if filename.endswith('.csv'):

            df = pd.read_csv(file)

        else:

            df = pd.read_excel(file)

        # =================================================
        # NORMALISASI NAMA KOLOM
        # =================================================

        df.columns = (
            df.columns
            .str.strip()
            .str.lower()
        )

        # =================================================
        # VALIDASI KOLOM
        # =================================================

        for col in numeric_cols:

            if col not in df.columns:

                return jsonify({
                    "success": False,
                    "error": f"Kolom '{col}' tidak ditemukan"
                }), 400

        # =================================================
        # CLEANING
        # =================================================

        for col in numeric_cols:

            df[col] = (
                df[col]
                .astype(str)
                .str.replace(",", ".", regex=False)
                .str.strip()
            )

            df[col] = pd.to_numeric(
                df[col],
                errors='coerce'
            )

        # =================================================
        # HAPUS DATA KOSONG
        # =================================================

        df = df.dropna(subset=numeric_cols)

        if len(df) == 0:

            return jsonify({
                "success": False,
                "error": "Dataset kosong setelah preprocessing"
            }), 400

        # =================================================
        # PREDICT
        # =================================================

        predictions = []

        for _, row in df.iterrows():

            values = [

                float(row[col])

                for col in numeric_cols

            ]

            # =============================================
            # FIX WARNING FEATURE NAME
            # =============================================

            X = pd.DataFrame(
                [values],
                columns=numeric_cols
            )

            X_scaled = scaler.transform(X)

            pred = model.predict(
                X_scaled
            )[0]

            pred_label = label_encoder.inverse_transform(
                [pred]
            )[0]

            proba = model.predict_proba(
                X_scaled
            )[0]

            probability = {

                label_encoder.classes_[i]:
                    round(float(proba[i]) * 100, 2)

                for i in range(len(proba))

            }

            predictions.append({

                "input": {

                    "produksi_tbs":
                        float(row['produksi_tbs']),

                    "rendeman_cpo":
                        float(row['rendeman_cpo']),

                    "produksi_kernel":
                        float(row['produksi_kernel']),

                    "limbah_tandan_kosong":
                        float(row['limbah_tandan_kosong']),

                    "limbah_cangkang":
                        float(row['limbah_cangkang']),

                    "limbah_serat":
                        float(row['limbah_serat']),

                    "varietas":
                        str(row['varietas'])
                        if 'varietas' in df.columns
                        else '-'

                },

                "prediction":
                    str(pred_label),

                "probability":
                    probability

            })

        end_time = time.time()

        return jsonify({

            "success": True,

            "total_data":
                len(predictions),

            "predictions":
                predictions,

            "execution_time":
                round(end_time - start_time, 4)

        })

    except Exception as e:

        return jsonify({

            "success": False,
            "error": str(e)

        }), 500

# =========================================================
# RUN SERVER
# =========================================================

if __name__ == '__main__':

    app.run(
        debug=True,
        host='0.0.0.0',
        port=5000
    )
