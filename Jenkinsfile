pipeline {
    agent any

    options {
        timestamps()
        disableConcurrentBuilds()
    }

    stages {
        stage('Checkout') {
            steps {
                checkout scm
            }
        }

        stage('Install dependencies') {
            steps {
                sh 'composer install --no-interaction --prefer-dist --no-progress'
                sh 'npm ci'
            }
        }

        stage('Test') {
            steps {
                sh 'php artisan test'
            }
        }

        stage('Build') {
            steps {
                sh 'npm run build'
            }
        }

        stage('Deploy') {
            steps {
                sshagent(credentials: ['app-ssh-credential']) {
                    sh '''
                        ssh -o StrictHostKeyChecking=no "$APP_BACKEND_HOST" \
                          "sudo mkdir -p /opt/blogflow && sudo chown -R \$(id -u):\$(id -g) /opt/blogflow"
                        rsync -az --delete \
                          --exclude=.git --exclude=node_modules --exclude=vendor \
                          --exclude=.env --exclude=.env.* \
                          ./ "$APP_BACKEND_HOST:/opt/blogflow/"
                        ssh -o StrictHostKeyChecking=no "$APP_BACKEND_HOST" \
                          "cd /opt/blogflow && bash deploy/deploy.sh"
                    '''
                }
            }
        }

        stage('Smoke test') {
            steps {
                sh 'curl --fail --show-error --silent "$APP_BACKEND_URL/health"'
            }
        }
    }

    post {
        success { echo 'Backend pipeline succeeded' }
        failure { echo 'Backend pipeline failed' }
        always { cleanWs() }
    }
}
