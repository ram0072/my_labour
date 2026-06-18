pipeline {
    agent any

    stages {
        stage('Checkout') {
            steps {
                echo 'Code fetched from GitHub'
            }
        }

        stage('Verify PHP Project') {
            steps {
                bat 'dir *.php'
            }
        }

        stage('Deploy to XAMPP') {
            steps {
                bat 'xcopy /E /I /Y "%WORKSPACE%" "C:\\xampp\\htdocs\\my_labour"'
            }
        }

        stage('Success') {
            steps {
                echo 'Labour Booking System deployed to XAMPP successfully'
            }
        }
    }
}
