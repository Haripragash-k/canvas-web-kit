import { Users, Store, Bike, Settings } from "lucide-react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";

const services = [
  {
    icon: Users,
    title: "For Customers",
    description: "Browse medicines, upload prescriptions, and enjoy doorstep delivery",
    features: ["Easy prescription upload", "Wide product range", "Order tracking", "Secure payments"],
  },
  {
    icon: Store,
    title: "For Pharmacies",
    description: "Manage inventory, verify prescriptions, and reach more customers",
    features: ["Inventory management", "Prescription verification", "Sales analytics", "Order processing"],
  },
  {
    icon: Bike,
    title: "For Delivery Partners",
    description: "Join our network and deliver healthcare to those who need it",
    features: ["Flexible schedule", "Real-time navigation", "Earnings tracking", "Support system"],
  },
  {
    icon: Settings,
    title: "For Administrators",
    description: "Comprehensive dashboard to oversee and manage all operations",
    features: ["User management", "System monitoring", "Reports & analytics", "Configuration control"],
  },
];

const Services = () => {
  return (
    <section id="services" className="py-16 md:py-24 bg-muted/30">
      <div className="container mx-auto px-4">
        <div className="text-center max-w-3xl mx-auto mb-12">
          <h2 className="text-3xl md:text-4xl font-bold mb-4">Our Services</h2>
          <p className="text-lg text-muted-foreground">
            Tailored solutions for everyone in the healthcare ecosystem
          </p>
        </div>
        
        <div className="grid md:grid-cols-2 gap-6">
          {services.map((service, index) => (
            <Card key={index} className="border-border hover:border-primary/50 transition-all duration-300 hover:shadow-lg">
              <CardHeader>
                <div className="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary/10 to-secondary/10 flex items-center justify-center mb-4">
                  <service.icon className="w-8 h-8 text-primary" />
                </div>
                <CardTitle className="text-2xl">{service.title}</CardTitle>
                <p className="text-muted-foreground">{service.description}</p>
              </CardHeader>
              <CardContent className="space-y-4">
                <ul className="space-y-2">
                  {service.features.map((feature, idx) => (
                    <li key={idx} className="flex items-center gap-2 text-sm">
                      <div className="w-1.5 h-1.5 rounded-full bg-primary"></div>
                      <span>{feature}</span>
                    </li>
                  ))}
                </ul>
                <Button variant="outline" className="w-full mt-4">
                  Learn More
                </Button>
              </CardContent>
            </Card>
          ))}
        </div>
      </div>
    </section>
  );
};

export default Services;
