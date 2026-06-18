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

        stage('Success') {
            steps {
                echo 'Labour Booking System Jenkins build successful'
            }
        }
    }
}
