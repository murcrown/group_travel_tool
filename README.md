<div align="center">

# 🌍 Group Travel Tool

### Collaborative trip planning, shared expenses, group decisions, and itinerary management in one place.

![Project Status](https://img.shields.io/badge/status-in%20development-yellow)
![Architecture](https://img.shields.io/badge/architecture-MVC-blue)
![Future Architecture](https://img.shields.io/badge/future-microservices-purple)
![License](https://img.shields.io/badge/license-Apache%202.0-green)

</div>

---

## ✈️ Overview

**Group Travel Tool** is a collaborative travel management application designed to help groups of friends plan trips together, make shared decisions, and manage expenses in a clear and organized way.

The project was originally developed as part of an academic web application assignment, following an **MVC architecture** as required by the delivery specifications. While the current version is still a work in progress, the long-term goal is to evolve the application into a more scalable and feature-rich platform for group travel planning.

Planning a trip with friends can quickly become messy: people suggest different destinations, expenses are paid by different members, debts become confusing, and itinerary decisions are often made informally across multiple chats.

Group Travel Tool aims to solve this by centralizing the main parts of group trip organization into a single application.

---

## 🚀 Core Features

| Feature                     | Description                                                                         |
| --------------------------- | ----------------------------------------------------------------------------------- |
| 👥 **Group Management**     | Create travel groups with friends and organize each trip in a dedicated space.      |
| 🗺️ **Itinerary Proposals** | Suggest destinations, activities, restaurants, accommodation, or transport options. |
| 🗳️ **Voting System**       | Let group members vote on proposals before adding them to the final itinerary.      |
| 💸 **Expense Tracking**     | Register shared expenses and keep financial information organized.                  |
| ⚖️ **Debt Management**      | Calculate who owes money to whom and reduce confusion between group members.        |
| 🧩 **Scalable Foundation**  | Built with MVC initially, with the possibility of evolving toward microservices.    |

---

## 👥 Group Management

Users can create groups for specific trips and manage members within each group. Each group acts as a dedicated space where travelers can coordinate their plans, proposals, and expenses.

---

## 🗺️ Itinerary Proposals

Group members can submit proposals for destinations, activities, or plans they would like to include in the trip itinerary.

Examples of proposals may include:

* Visiting a specific city or landmark.
* Adding a restaurant to the plan.
* Scheduling an activity or experience.
* Suggesting accommodation or transport options.

---

## 🗳️ Voting System

Instead of relying on informal decisions, proposals can be voted on by group members. This allows the group to decide democratically whether a proposal should be added to the final itinerary.

The goal is to make planning more transparent, fair, and participative.

---

## 💸 Expense and Debt Management

The application helps users track shared expenses during the trip. Members can register payments and expenses so the system can calculate outstanding debts between participants.

This feature is designed to reduce confusion around questions like:

* Who paid for what?
* How much does each person owe?
* Who needs to reimburse whom?
* Are all expenses balanced?

---

## 📌 Project Status

> ⚠️ This project is currently under active development.

The current version includes the core foundation of the application, but several areas still need refinement, optimization, and additional functionality. Some features may be incomplete, experimental, or subject to change as the project evolves.

---

## 🏗️ Architecture

The application currently follows the **Model-View-Controller (MVC)** architectural pattern.

This structure was chosen because it matched the initial academic requirements of the project and provides a clear separation of concerns:

```text
app/
├── models/        # Data and business logic
├── views/         # User interface templates
├── controllers/   # Request handling and application flow
└── config/        # Database and environment configuration
```

### Current Approach

* **Models** handle the data and business logic.
* **Views** manage the user interface.
* **Controllers** coordinate requests, user actions, and application flow.

### Possible Future Evolution

As the project grows, the architecture may evolve toward a **microservices-based approach**. This would make it easier to add new features, separate responsibilities, scale individual services, and improve long-term maintainability.

---

## 🛠️ Tech Stack

> Update this section according to the final technologies used in your repository.

The initial version of the project may include technologies such as:

| Area              | Technology                  |
| ----------------- | --------------------------- |
| Frontend          | HTML5, CSS3, JavaScript     |
| Backend           | PHP                         |
| Database          | MySQL                       |
| Architecture      | MVC                         |
| Local Environment | XAMPP / Apache / phpMyAdmin |

Additional tools or frameworks may be introduced in future versions as the project evolves.

---

## 🧭 Roadmap

Planned or possible improvements include:

* [ ] More robust user authentication and authorization.
* [ ] Better group invitation and member management workflows.
* [ ] Improved expense-splitting logic.
* [ ] More polished and responsive user interface.
* [ ] Notifications for votes, expenses, and itinerary updates.
* [ ] Enhanced itinerary visualization.
* [ ] Better validation, error handling, and security improvements.
* [ ] Currency support for international trips.
* [ ] File uploads for receipts and travel documents.
* [ ] Map integration.
* [ ] Calendar integration.
* [ ] Travel checklist management.
* [ ] Role-based permissions within groups.
* [ ] API-first architecture.
* [ ] Possible migration to microservices.

---

## 💡 Why This Project Matters

Group Travel Tool is not only a trip-planning application. It is also a practical exercise in designing a real-world collaborative system where users need to interact, make decisions, and share financial responsibilities.

The project explores important software development concepts such as:

* User management.
* Relational data modeling.
* MVC architecture.
* Voting logic.
* Expense calculation.
* Collaborative workflows.
* Scalable feature planning.

It is intended to grow from an academic project into a more complete and maintainable application.

---

## 📦 Local Installation

> ⚠️ The project has currently only been tested in a local development environment using **XAMPP**, **Apache**, **MySQL**, and **phpMyAdmin**.

The installation process below describes the current local setup. It may change in the future if the project is deployed, containerized, or migrated to a different architecture.

1. Clone the repository:

```bash
git clone https://github.com/your-username/group-travel-tool.git
```

2. Move or copy the project folder into your XAMPP `htdocs` directory:

```text
/xampp/htdocs/group-travel-tool
```

3. Start the required services from the XAMPP Control Panel:

```text
Apache
MySQL
```

4. Open phpMyAdmin in your browser:

```text
http://localhost/phpmyadmin
```

5. Create a new MySQL database for the project.

6. Import the provided database schema if the repository includes a `.sql` file.

7. Update the database connection settings in the project configuration file according to your local environment. For a typical XAMPP setup, this may include values such as:

```text
Host: localhost
User: root
Password:
Database: your_database_name
```

8. Open the application in your browser:

```text
http://localhost/group-travel-tool
```

> The exact path may vary depending on the project folder name and internal routing structure.

---

## ▶️ Usage

Once the application is running, users can:

1. Create an account or log in.
2. Create a travel group.
3. Add members to the group.
4. Submit itinerary proposals.
5. Vote on proposals.
6. Add approved proposals to the final itinerary.
7. Register shared expenses.
8. Review debts between group members.

---

## ⚠️ Current Limitations

This project is still being improved. Some limitations may include:

* Limited UI polish in some areas.
* Basic validation in certain forms.
* Incomplete or evolving business logic.
* Features that may require further testing.
* Architecture that may change in future versions.

These limitations are part of the natural development process and will be addressed progressively.

---

## 🤝 Contributing

Contributions, suggestions, and feedback are welcome.

As the project is still evolving, any contribution should focus on improving code quality, usability, maintainability, and scalability.

Potential contribution areas include:

* Refactoring existing code.
* Improving UI and accessibility.
* Enhancing validation and error handling.
* Adding tests.
* Improving documentation.
* Expanding the expense management system.
* Improving the voting and itinerary workflow.

---

## 📄 License

This project currently uses the **Apache License 2.0** on a provisional basis.

The license may change in the future as the project evolves, especially if the goal becomes to make the project more open, collaborative, or easier to reuse. Any license change will be reflected in the repository documentation.

---

## 👤 Author

Developed by **Brayan**.

This project was created as part of a web application development learning process and is intended to continue evolving over time.

---

<div align="center">

### 🌍 Plan together. Decide together. Travel better.

**Group Travel Tool** is an early-stage project with a clear purpose: making group travel planning easier, fairer, and more organized.

</div>
