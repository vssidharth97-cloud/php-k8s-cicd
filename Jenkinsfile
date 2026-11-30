
pipeline {
    agent any

    environment {
        AWS_REGION = 'us-west-2'
        ECR_REPOSITORY = 'php-k8s-cicd'
        AWS_ACCOUNT_ID = '699933108684'
        IMAGE_URI = '699933108684.dkr.ecr.us-west-2.amazonaws.com/php-k8s-cicd'
    }

    stages {

        stage('Checkout') {
            steps {
                echo 'Checking out PHP application from GitHub'
                checkout scm
            }
        }

        stage('Build Docker Image') {
            steps {
                sh '''
                    docker build -t ${ECR_REPOSITORY}:${BUILD_NUMBER} .
                    docker tag ${ECR_REPOSITORY}:${BUILD_NUMBER} ${IMAGE_URI}:${BUILD_NUMBER}
                    docker tag ${ECR_REPOSITORY}:${BUILD_NUMBER} ${IMAGE_URI}:latest
                '''
            }
        }

        stage('Verify Docker Image') {
            steps {
                sh '''
                    docker image inspect ${IMAGE_URI}:${BUILD_NUMBER}
                '''
            }
        }

        stage('Login to Amazon ECR') {
            steps {
                sh '''
                    aws ecr get-login-password --region ${AWS_REGION} | \
                    docker login --username AWS --password-stdin \
                    ${AWS_ACCOUNT_ID}.dkr.ecr.${AWS_REGION}.amazonaws.com
                '''
            }
        }

        stage('Push Image to ECR') {
            steps {
                sh '''
                    docker push ${IMAGE_URI}:${BUILD_NUMBER}
                    docker push ${IMAGE_URI}:latest
                '''
            }
        }
    }

    post {
        always {
            sh '''
                docker logout ${AWS_ACCOUNT_ID}.dkr.ecr.${AWS_REGION}.amazonaws.com || true
            '''
            echo 'CI pipeline execution completed'
        }
    }
}
