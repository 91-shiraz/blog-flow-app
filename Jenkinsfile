pipeline {
    agent any

    parameters {
        string(name: 'BACKEND_SSH_TARGET', defaultValue: 'ubuntu@47.128.241.111', description: 'Backend SSH target')
        string(name: 'APP_BACKEND_URL', defaultValue: 'http://47.128.241.111:8000', description: 'Backend public URL')
        string(name: 'DB_HOST', defaultValue: 'blogflow-dev-rds.cr0kue8sihc2.ap-southeast-1.rds.amazonaws.com', description: 'RDS address')
        string(name: 'DB_DATABASE', defaultValue: 'blogflow', description: 'RDS database name')
        string(name: 'DB_USERNAME', defaultValue: 'blogflow', description: 'RDS username')
        string(name: 'APP_URL', defaultValue: 'http://13.212.74.164', description: 'Frontend public URL')
    }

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
                withCredentials([string(credentialsId: 'blogflow-app-key', variable: 'TEST_APP_KEY')]) {
                    sh 'env -u DB_CONNECTION -u DB_DATABASE -u DB_HOST -u DB_PORT -u DB_USERNAME -u DB_PASSWORD APP_KEY="$TEST_APP_KEY" php artisan test --testsuite=Unit'
                }
            }
        }

        stage('Build') {
            steps {
                sh 'npm run build'
            }
        }

        stage('Deploy') {
            steps {
                withCredentials([
                    string(credentialsId: 'blogflow-db-password', variable: 'DB_PASSWORD'),
                    string(credentialsId: 'blogflow-app-key', variable: 'APP_KEY')
                ]) {
                    sshagent(credentials: ['app-ssh-credential']) {
                        sh '''
                            test -n "$BACKEND_SSH_TARGET"
                            ssh -o StrictHostKeyChecking=no "$BACKEND_SSH_TARGET" \
                              "sudo mkdir -p /opt/blogflow && sudo chown -R ubuntu:ubuntu /opt/blogflow"
                            python3 - <<'PY'
import os

values = {
    "APP_NAME": "BlogFlow",
    "APP_ENV": "production",
    "APP_KEY": os.environ["APP_KEY"],
    "APP_DEBUG": "false",
    "APP_URL": os.environ["APP_URL"],
    "LOG_CHANNEL": "stack",
    "LOG_LEVEL": "error",
    "DB_CONNECTION": "mysql",
    "DB_HOST": os.environ["DB_HOST"],
    "DB_PORT": "3306",
    "DB_DATABASE": os.environ["DB_DATABASE"],
    "DB_USERNAME": os.environ["DB_USERNAME"],
    "DB_PASSWORD": os.environ["DB_PASSWORD"],
    "CACHE_STORE": "database",
    "SESSION_DRIVER": "database",
    "QUEUE_CONNECTION": "database",
}

with open(".env.deploy", "w", encoding="utf-8") as env_file:
    for key, value in values.items():
        env_file.write(f"{key}={value}" + "\\n")
PY
                            RSYNC_RSH="ssh -o StrictHostKeyChecking=no" rsync -az --delete \
                              --exclude=.git --exclude=node_modules --exclude=vendor \
                              --exclude=.env --exclude=.env.* \
                              ./ "$BACKEND_SSH_TARGET:/opt/blogflow/"
                            scp -o StrictHostKeyChecking=no .env.deploy "$BACKEND_SSH_TARGET:/opt/blogflow/.env"
                            rm -f .env.deploy
                            ssh -o StrictHostKeyChecking=no "$BACKEND_SSH_TARGET" \
                              "cd /opt/blogflow && bash deploy/install-service.sh"
                        '''
                    }
                }
            }
        }

        stage('Smoke test') {
            steps {
                sh 'test -n "$APP_BACKEND_URL"; curl --fail --show-error --silent "$APP_BACKEND_URL/health"'
            }
        }
    }

    post {
        success { echo 'Backend pipeline succeeded' }
        failure { echo 'Backend pipeline failed' }
        always { cleanWs() }
    }
}
