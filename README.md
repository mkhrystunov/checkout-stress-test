# 🚀 Performance Stress Test Guide

Follow these steps to set up the environment, reset all data, and execute the k6 stress test.

---

## 🛠️ Step 1: Start the Infrastructure
Build and start the Docker containers in the background:
```bash
docker compose up -d --build
```

## 🧹 Step 2: Clean and Initialize Environment
Run these commands to ensure you are testing against a clean state. This includes a full Redis flush to clear any stale messages from the queue.
```bash
# Install PHP dependencies
docker compose exec php composer install

# Flush Redis (Clear all queues and cache)
docker compose exec redis redis-cli flushall

# Reset Database (Drop, Create, Migrate, and Load Fixtures)
docker compose exec php bin/console doctrine:database:drop --force --if-exists
docker compose exec php bin/console doctrine:database:create
docker compose exec php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec php bin/console doctrine:fixtures:load --no-interaction
```

## 📨 Step 3: Start the Message Consumer
Open a new terminal window and run the following command to watch the messages being processed in real-time:
```bash
docker compose exec php bin/console messenger:consume async -vv
```

## 📈 Step 4: Run the Stress Test
Execute the k6 script to begin the load simulation:
```bash
docker compose run --rm k6 run /scripts/stress_test.js
```
