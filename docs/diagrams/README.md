# Tulime Livestock System — Technical Diagrams

All diagrams follow industry-standard black-and-white notation suitable for technical documentation and academic reports.

## 1. System Architecture Diagram
Layered MVC + Domain Action Architecture (Presentation, Application, and Data/Storage Tiers).

![System Architecture Diagram](./01-system-architecture.png)

## 2. Data Flow Diagram (Level 1 DFD)
Standard Gane-Sarson notation showing External Entities (`E1`, `E2`), Processes (`1.0`–`5.0`), Data Stores (`D1`–`D6`), and labeled Data Flows.

![Data Flow Diagram](./02-data-flow-diagram.png)

## 3. Process Sequence Diagram
Standard UML 2.5 sequence diagram covering Herd Registration, Activity Logging (Clinical vs. Farm Maintenance), Marketplace Publishing, Public Browsing, Buyer Inquiries, and Transactional Sale Closure.

![Process Sequence Diagram](./03-process-sequence-diagram.png)

## 4. Entity-Relationship Diagram (ERD)
Database entities, attributes, keys, and relationships across `users`, `animals`, `animal_activities`, `listings`, `listing_photos`, and `messages`.

![Entity-Relationship Diagram](./04-entity-relationship-diagram.png)
