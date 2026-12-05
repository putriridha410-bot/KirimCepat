pipeline {
    agent any

    environment {
        IMAGE_NAME = 'jonathanrionaldo/kirimcepat'
        REGISTRY_CREDENTIALS = 'dockerhub-credentials'
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
            }
        }

        stage('Test') {
            steps {
                // Jalankan test di dalam container (sesuaikan target/perintah test Laravel/stack KirimCepat)
                bat 'docker build --target test -t %IMAGE_NAME%:test-%BUILD_NUMBER% .'
                bat 'docker run --rm %IMAGE_NAME%:test-%BUILD_NUMBER%'
            }
        }

        stage('Build Image') {
            steps {
                bat 'docker build -t %IMAGE_NAME%:%BUILD_NUMBER% -t %IMAGE_NAME%:latest .'
            }
        }

        stage('Push Image') {
            when {
                branch 'main'
            }
            steps {
                withCredentials([usernamePassword(credentialsId: REGISTRY_CREDENTIALS,
                    usernameVariable: 'USER', passwordVariable: 'PASS')]) {
                    bat 'echo %PASS%| docker login -u %USER% --password-stdin'
                    bat 'docker push %IMAGE_NAME%:%BUILD_NUMBER%'
                    bat 'docker push %IMAGE_NAME%:latest'
                }
            }
        }

        stage('Deploy') {
            when {
                branch 'main'
            }
            steps {
                // Jika file .env disimpan di Jenkins Credentials sebagai Secret file, gunakan withCredentials([file(credentialsId: '...', variable: 'ENV_FILE')])
                bat 'docker compose pull app && docker compose up -d'
            }
        }

        stage('Smoke Test') {
            when {
                branch 'main'
            }
            steps {
                bat 'ping -n 16 127.0.0.1 >nul && curl -fsS http://localhost:8000/health'
            }
        }
    }

    post {
        success {
            echo 'Pipeline SUKSES: build, test, dan deployment KirimCepat berjalan baik.'
        }
        failure {
            echo 'Pipeline GAGAL: periksa stage yang merah pada console log.'
        }
        always {
            echo 'Selesai build 🏁OYYY'
        }
    }
}
