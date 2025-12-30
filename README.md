# 🌍 Environment-Aware Application on AWS Elastic Beanstalk

A production-style **environment-aware PHP application** deployed on **AWS Elastic Beanstalk**, demonstrating configuration-driven behavior, application health checks, failure simulation, recovery, and cost-conscious cleanup.

This project focuses on **real operational understanding**, not just deployment.

---

## 🚀 Project Overview

This project demonstrates how to:

* Deploy a PHP application using **entity["organization","AWS Elastic Beanstalk","aws managed application service"]**
* Externalize configuration using environment variables
* Implement an application-level `/health` endpoint
* Integrate the application with an **Application Load Balancer (ALB)**
* Simulate failures and observe platform health transitions
* Recover without redeploying code
* Clean up infrastructure to control cost

---

## 🧱 Architecture

**Initial Phase**

* Single-instance Elastic Beanstalk environment
* Used for low-cost testing and validation

**Final Phase**

* Load-balanced Elastic Beanstalk environment
* Application Load Balancer (ALB)
* Min instances: 1 | Max instances: 1–2 (cost-controlled)

```
User
  ↓
Application Load Balancer
  ↓
Elastic Beanstalk Environment
  ↓
EC2 Instance (PHP App)
```

---

## 🧪 Key Features

### 1️⃣ Environment-Aware Configuration

The application behavior is controlled using environment properties:

| Variable              | Purpose                             |
| --------------------- | ----------------------------------- |
| `APP_ENV`             | Environment identifier (production) |
| `FEATURE_FLAG_NEW_UI` | Feature flag toggle                 |
| `FAILURE_SIMULATION`  | Simulates application failure       |
| `OWNER`               | Deployment owner                    |

No code changes are required to alter behavior.

---

### 2️⃣ Health Endpoint (`/health`)

* Returns **HTTP 200** when healthy
* Returns **HTTP 500** when failure simulation is enabled

This endpoint is used by the **ALB health check** to determine application health.

---

### 3️⃣ Load Balancer Health Checks

* Health check path: `/health`
* Configured at **process level** in Elastic Beanstalk
* ALB automatically marks targets healthy/unhealthy

This enables real production-style monitoring.

---

### 4️⃣ Failure Simulation & Recovery

#### Failure Simulation

```env
FAILURE_SIMULATION=true
```

Result:

* `/health` returns 500
* ALB marks target unhealthy
* Environment health → **Severe**

#### Recovery (No Redeploy)

```env
FAILURE_SIMULATION=false
```

Result:

* `/health` returns 200
* Environment health → **OK**

---

## 📦 Application Structure

```
.
├── index.php          # Main application
├── env-aware-eb-app-v2.zip
└── README.md
```

The ZIP archive is uploaded using **Upload and Deploy**, simulating a CI/CD artifact.

---

## 🧹 Cost Control & Cleanup

* Load-balanced environment was used **temporarily**
* Instance counts were restricted to avoid scaling costs
* Environment was **terminated after validation**

This ensures zero unnecessary cloud spend.

---

## 🧠 Key Learnings

* Configuration should be externalized, not hardcoded
* Application health ≠ instance health
* Load balancers provide true application visibility
* Failures should be simulated safely
* Recovery should not require redeployment
* Cost control is part of engineering responsibility

---

## 🧑‍💻 Interview-Ready Summary

> Built an environment-aware PHP application on AWS Elastic Beanstalk, externalized configuration via environment properties, implemented ALB-based health checks using a `/health` endpoint, simulated and recovered from application failures without redeploying code, and cleaned up infrastructure to control costs.

---

## 📸 Screenshots

Screenshots documenting each stage of the project are available in the `screenshots/` directory and are referenced step-by-step in the project report.

---

## ✅ Status

✔ Project completed
✔ Infrastructure cleaned up
✔ Ready for portfolio / interviews

---

## 📄 License

This project is for learning and portfolio purposes.
